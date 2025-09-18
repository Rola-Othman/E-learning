<?php

namespace Database\Seeders;

use App\Models\PaymentSetting;
use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = array(
            array('id' => '1', 'key' => 'site_name', 'value' => 'EDU CORE', 'created_at' => '2025-06-26 19:35:55', 'updated_at' => '2025-06-30 09:50:21'),
            array('id' => '2', 'key' => 'phone', 'value' => '+1 (387) 412-2241', 'created_at' => '2025-06-26 19:35:55', 'updated_at' => '2025-06-26 19:35:55'),
            array('id' => '3', 'key' => 'location', 'value' => 'Riyadh', 'created_at' => '2025-06-26 19:35:55', 'updated_at' => '2025-06-30 09:50:21'),
            array('id' => '4', 'key' => 'default_currency', 'value' => 'USD', 'created_at' => '2025-06-26 19:35:55', 'updated_at' => '2025-06-30 09:50:21'),
            array('id' => '5', 'key' => 'currency_icon', 'value' => '$', 'created_at' => '2025-06-26 19:35:55', 'updated_at' => '2025-06-26 19:35:55'),
            array('id' => '6', 'key' => 'commission_rate', 'value' => '70', 'created_at' => '2025-06-29 05:14:51', 'updated_at' => '2025-06-29 05:14:51'),
            array('id' => '7', 'key' => 'sender_email', 'value' => 'admin@gmail.com', 'created_at' => '2025-07-14 12:19:44', 'updated_at' => '2025-07-14 12:19:44'),
            array('id' => '8', 'key' => 'receiver_email', 'value' => 'admin.support@gmail.com', 'created_at' => '2025-07-14 12:19:44', 'updated_at' => '2025-07-14 12:19:44'),
            array('id' => '9', 'key' => 'site_logo', 'value' => '/uploads/educore_687f8368210c9.png', 'created_at' => '2025-07-22 15:26:16', 'updated_at' => '2025-07-22 15:26:16'),
            array('id' => '10', 'key' => 'site_footer_logo', 'value' => '/uploads/educore_687f98bfcd976.png', 'created_at' => '2025-07-22 15:26:16', 'updated_at' => '2025-07-22 16:57:19'),
            array('id' => '11', 'key' => 'site_favicon', 'value' => '/uploads/educore_687f98de78ef6.png', 'created_at' => '2025-07-22 15:26:16', 'updated_at' => '2025-07-22 16:57:50'),
            array('id' => '12', 'key' => 'site_breadcrumb', 'value' => '/uploads/educore_687f99567accf.jpg', 'created_at' => '2025-07-22 15:26:16', 'updated_at' => '2025-07-22 16:59:50'),
            array('id' => '13', 'key' => 'mail_mailer', 'value' => 'smtp', 'created_at' => '2025-07-23 07:29:28', 'updated_at' => '2025-07-23 07:29:28'),
            array('id' => '14', 'key' => 'mail_host', 'value' => 'sandbox.smtp.mailtrap.io', 'created_at' => '2025-07-23 07:29:28', 'updated_at' => '2025-07-23 07:29:28'),
            array('id' => '15', 'key' => 'mail_port', 'value' => '2525', 'created_at' => '2025-07-23 07:29:28', 'updated_at' => '2025-07-23 07:29:28'),
            array('id' => '16', 'key' => 'mail_username', 'value' => '5232e99c314b5d', 'created_at' => '2025-07-23 07:29:28', 'updated_at' => '2025-07-23 07:29:28'),
            array('id' => '17', 'key' => 'mail_password', 'value' => 'f885cb7c2133f4', 'created_at' => '2025-07-23 07:29:28', 'updated_at' => '2025-07-23 07:29:28'),
            array('id' => '18', 'key' => 'mail_encryption', 'value' => 'tls', 'created_at' => '2025-07-23 07:29:28', 'updated_at' => '2025-07-23 07:29:28'),
            array('id' => '19', 'key' => 'mail_queue', 'value' => '1', 'created_at' => '2025-07-23 07:29:28', 'updated_at' => '2025-07-23 07:29:28')
        );

        $payment_settings = array(
            array('id' => '3', 'key' => 'paypal_mode', 'value' => 'sandbox', 'created_at' => '2025-06-24 10:49:41', 'updated_at' => '2025-06-25 09:06:15'),
            array('id' => '4', 'key' => 'paypal_currency', 'value' => 'USD', 'created_at' => '2025-06-24 10:49:41', 'updated_at' => '2025-06-25 10:06:53'),
            array('id' => '5', 'key' => 'paypal_rate', 'value' => '375', 'created_at' => '2025-06-24 10:49:41', 'updated_at' => '2025-06-25 10:06:53'),
            array('id' => '6', 'key' => 'paypal_client_id', 'value' => 'AVed7K3m_jQQg1lYT1kvFVuYS4eXuTgdtvz2rP1N6-rV_r4x2DSTjJSJSbXBgh441hx9LwijVWyY7erD', 'created_at' => '2025-06-24 10:49:41', 'updated_at' => '2025-06-25 10:06:53'),
            array('id' => '7', 'key' => 'paypal_client_secret', 'value' => 'EHFZT4J8BYge6-QoKKzsgHWpwsRmQ97xn2fFgyQNPfO00ieTY_tPF_lJWAXr_uvPf833W_0vR2OT-IDh', 'created_at' => '2025-06-24 10:49:41', 'updated_at' => '2025-06-25 10:06:53'),
            array('id' => '8', 'key' => 'paypal_app_id', 'value' => 'APP-80W284485P519543T', 'created_at' => '2025-06-24 10:49:41', 'updated_at' => '2025-06-25 10:06:53'),
            array('id' => '9', 'key' => 'stripe_status', 'value' => 'active', 'created_at' => '2025-06-25 14:11:45', 'updated_at' => '2025-06-25 14:11:45'),
            array('id' => '10', 'key' => 'stripe_currency', 'value' => 'USD', 'created_at' => '2025-06-25 14:11:45', 'updated_at' => '2025-06-25 14:26:01'),
            array('id' => '11', 'key' => 'stripe_currency_rate', 'value' => '321', 'created_at' => '2025-06-25 14:11:45', 'updated_at' => '2025-06-25 14:26:01'),
            array('id' => '12', 'key' => 'stripe_publishable_key', 'value' => 'pk_test_51RdrLVRudvgyyzN92egtMzZ7OulBNNLGch1D9SZzO8F38FGmORlDfnliNPjDT3T6n6LoCgGzHk7Rk159wLAJqpEc00JBCcZmJ8', 'created_at' => '2025-06-25 14:11:45', 'updated_at' => '2025-06-25 14:26:01'),
            array('id' => '13', 'key' => 'stripe_secret', 'value' => 'sk_test_51RdrLVRudvgyyzN9F6Kx45oKIti3ZfnzhyFfG0NkGXWVX2VpaHFmQ4lWkPW0q5LoVpaSlRELyBBOQIasYl7LM8SC00EMH0h2b8', 'created_at' => '2025-06-25 14:11:45', 'updated_at' => '2025-06-25 14:26:01')
        );

        Setting::insert($settings);
        PaymentSetting::insert($payment_settings);
    }
}
