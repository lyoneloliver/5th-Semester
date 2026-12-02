<?php

use App\Database\Migrations\CreateStoreSettings;
use App\Models\StoreSettingModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

require_once APPPATH . 'Database/Migrations/2026-12-02-131100_CreateStoreSettings.php';

/**
 * @internal
 */
final class StoreSettingsTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;

    public function testMigrationCreatesDefaultsAndSettingsCanBeUpdated(): void
    {
        (new CreateStoreSettings())->up();

        $model = new StoreSettingModel();
        $settings = $model->find(1);

        $this->assertNotNull($settings);
        $this->assertEqualsWithDelta(0.00, (float) $settings['shipping_fee'], 0.01);
        $this->assertEqualsWithDelta(0.00, (float) $settings['free_shipping_threshold'], 0.01);

        $this->assertTrue($model->update(1, [
            'shipping_fee' => '12500.50',
            'free_shipping_threshold' => '250000.00',
            'bank_accounts' => 'Bank Example - 1234567890',
            'payment_instructions' => 'Transfer sebelum batas waktu.',
            'store_contact' => '081234567890',
        ]));

        $settings = $model->find(1);

        $this->assertNotNull($settings);
        $this->assertEqualsWithDelta(12500.50, (float) $settings['shipping_fee'], 0.01);
        $this->assertEqualsWithDelta(250000.00, (float) $settings['free_shipping_threshold'], 0.01);
        $this->assertSame('Bank Example - 1234567890', $settings['bank_accounts']);
        $this->assertSame('Transfer sebelum batas waktu.', $settings['payment_instructions']);
        $this->assertSame('081234567890', $settings['store_contact']);
    }
}
