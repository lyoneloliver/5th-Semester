<?php

use App\Libraries\OrderWorkflow;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class OrderWorkflowTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;

    protected function setUp(): void
    {
        parent::setUp();
        $forge = \Config\Database::forge('tests');

        foreach (['order_status_history', 'order_items', 'orders', 'products'] as $table) {
            $forge->dropTable($table, true);
        }

        $forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'stock' => ['type' => 'INT', 'default' => 0],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $forge->addKey('id', true);
        $forge->createTable('products');

        $forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true],
            'order_number' => ['type' => 'VARCHAR', 'constraint' => 32],
            'user_id' => ['type' => 'INT'],
            'order_status' => ['type' => 'VARCHAR', 'constraint' => 30],
            'payment_status' => ['type' => 'VARCHAR', 'constraint' => 30],
            'payment_proof' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'payment_verified_by' => ['type' => 'INT', 'null' => true],
            'payment_verified_at' => ['type' => 'DATETIME', 'null' => true],
            'payment_reviewed_by' => ['type' => 'INT', 'null' => true],
            'payment_reviewed_at' => ['type' => 'DATETIME', 'null' => true],
            'payment_review_note' => ['type' => 'TEXT', 'null' => true],
            'tracking_number' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'stock_reserved' => ['type' => 'TINYINT', 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $forge->addKey('id', true);
        $forge->createTable('orders');

        $forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true],
            'order_id' => ['type' => 'INT'],
            'product_id' => ['type' => 'INT', 'null' => true],
            'product_name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'product_slug' => ['type' => 'VARCHAR', 'constraint' => 180],
            'quantity' => ['type' => 'INT'],
            'unit_price' => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'line_total' => ['type' => 'DECIMAL', 'constraint' => '12,2'],
        ]);
        $forge->addKey('id', true);
        $forge->createTable('order_items');

        $forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true],
            'order_id' => ['type' => 'INT'],
            'from_status' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'to_status' => ['type' => 'VARCHAR', 'constraint' => 30],
            'actor_id' => ['type' => 'INT', 'null' => true],
            'note' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $forge->addKey('id', true);
        $forge->createTable('order_status_history');
    }

    public function testPaymentApprovalStartsWarehouseProcessingAndRecordsHistory(): void
    {
        $orderId = (new OrderModel())->insert([
            'order_number' => 'SETEST001',
            'user_id' => 10,
            'order_status' => 'awaiting_payment',
            'payment_status' => 'pending_review',
            'payment_proof' => 'proof.jpg',
            'stock_reserved' => 1,
        ]);

        $result = (new OrderWorkflow())->reviewPayment($orderId, 20, true, 'Cocok');
        $order = (new OrderModel())->find($orderId);
        $history = db_connect()->table('order_status_history')->where('order_id', $orderId)->get()->getRowArray();

        $this->assertTrue($result['success']);
        $this->assertSame('processing', $order['order_status']);
        $this->assertSame('verified', $order['payment_status']);
        $this->assertSame('awaiting_payment', $history['from_status']);
        $this->assertSame('processing', $history['to_status']);
        $this->assertSame(20, (int) $history['actor_id']);
        $this->assertStringContainsString('Cocok', $history['note']);
    }

    public function testCustomerCancellationRestoresReservedStockOnce(): void
    {
        $db = db_connect();
        $db->table('products')->insert(['name' => 'Test product', 'stock' => 4]);
        $productId = $db->insertID();
        $orderId = (new OrderModel())->insert([
            'order_number' => 'SETEST002',
            'user_id' => 10,
            'order_status' => 'awaiting_payment',
            'payment_status' => 'unpaid',
            'stock_reserved' => 1,
        ]);
        (new OrderItemModel())->insert([
            'order_id' => $orderId,
            'product_id' => $productId,
            'product_name' => 'Test product',
            'product_slug' => 'test-product',
            'quantity' => 2,
            'unit_price' => '100.00',
            'line_total' => '200.00',
        ]);

        $workflow = new OrderWorkflow();
        $result = $workflow->cancel($orderId, 10, 'Dibatalkan pelanggan.', true);
        $secondAttempt = $workflow->cancel($orderId, 10, 'Dibatalkan lagi.', true);
        $order = (new OrderModel())->find($orderId);
        $product = $db->table('products')->where('id', $productId)->get()->getRowArray();

        $this->assertTrue($result['success']);
        $this->assertFalse($secondAttempt['success']);
        $this->assertSame('cancelled', $order['order_status']);
        $this->assertSame(0, (int) $order['stock_reserved']);
        $this->assertSame(6, (int) $product['stock']);
        $this->assertSame(1, $db->table('order_status_history')->where('order_id', $orderId)->countAllResults());
    }

    public function testWarehouseShipmentAndCompletionAreRecordedInOrder(): void
    {
        $orderId = (new OrderModel())->insert([
            'order_number' => 'SETEST003',
            'user_id' => 10,
            'order_status' => 'processing',
            'payment_status' => 'verified',
            'stock_reserved' => 1,
        ]);
        $workflow = new OrderWorkflow();

        $shipped = $workflow->updateWarehouseStatus($orderId, 20, 'RESI123', null);
        $completed = $workflow->updateWarehouseStatus($orderId, 20, '', 'Pelanggan menerima pesanan.');
        $order = (new OrderModel())->find($orderId);
        $history = db_connect()->table('order_status_history')
            ->where('order_id', $orderId)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $this->assertTrue($shipped['success']);
        $this->assertTrue($completed['success']);
        $this->assertSame('completed', $order['order_status']);
        $this->assertSame('RESI123', $order['tracking_number']);
        $this->assertSame(0, (int) $order['stock_reserved']);
        $this->assertSame('processing', $history[0]['from_status']);
        $this->assertSame('shipped', $history[0]['to_status']);
        $this->assertSame('shipped', $history[1]['from_status']);
        $this->assertSame('completed', $history[1]['to_status']);
    }
}
