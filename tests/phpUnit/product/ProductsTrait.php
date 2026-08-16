<?php

namespace App\Tests\phpUnit\product;

use App\Entity\Product;
use App\Entity\ValueObject\Currency;
use App\Entity\ValueObject\Money;

trait ProductsTrait
{

    protected function getRandomProduct(): Product
    {
        $products = $this->getProducts();

        $randomId = array_rand($products);
        $product = $products[$randomId];
        $product->setStock(100);
        return $product;
    }

    /**
     * @param int $count
     * @return Product[]
     */
    protected function getRandomProducts(int $count): array
    {
        if ($count <= 0) {
            $count = 1;
        }

        $products = $this->getProducts();

        $randomIds = array_rand($products, $count);
        $randomProducts = [];

        foreach ($randomIds as $id) {
            $product = $products[$id];
            $product->setStock(100);
            $randomProducts[] = $product;
        }
        return $randomProducts;
    }

    /**
     * @return Product[]
     */
    private function getProducts(): array
    {
        $products = [
            new Product("Test Product", "test_product", new Money(100, Currency::EUR)),
            new Product("Printer xxxx", "printer_xxxx", new Money(29900, Currency::EUR)),
            new Product("USB-C Ladekabel 2m", "usb_c_ladekabel_2m", new Money(1050, Currency::EUR)),
            new Product("Bluetooth Kopfhörer", "bluetooth_kopfhoerer", new Money(4999, Currency::EUR)),
            new Product("Wireless Maus", "wireless_maus", new Money(1999, Currency::EUR)),
            new Product("Mechanische Tastatur", "mechanische_tastatur", new Money(8999, Currency::EUR)),
            new Product("27 Zoll Monitor 4K", "27_zoll_monitor_4k", new Money(32999, Currency::EUR)),
            new Product("Webcam Full HD", "webcam_full_hd", new Money(3499, Currency::EUR)),
            new Product("USB-Hub 7-Port", "usb_hub_7_port", new Money(2499, Currency::EUR)),
            new Product("Externe SSD 1TB", "externe_ssd_1tb", new Money(8999, Currency::EUR)),
            new Product("Powerbank 20000mAh", "powerbank_20000mah", new Money(3999, Currency::EUR)),
            new Product("HDMI Kabel 3m", "hdmi_kabel_3m", new Money(899, Currency::EUR)),
            new Product("Laptop-Ständer", "laptop_staender", new Money(2999, Currency::EUR)),
            new Product("Mauspad XXL", "mauspad_xxl", new Money(1499, Currency::EUR)),
            new Product("Smart-Home-Steckdose", "smart_home_steckdose", new Money(1799, Currency::EUR)),
            new Product("WLAN-Repeater", "wlan_repeater", new Money(2299, Currency::EUR)),
            new Product("Grafiktablett", "grafiktablett", new Money(6999, Currency::EUR)),
            new Product("Dockingstation USB-C", "dockingstation_usb_c", new Money(9999, Currency::EUR)),
            new Product("Kabelloses Ladepad", "kabelloses_ladepad", new Money(2499, Currency::EUR)),
            new Product("Mikrofon USB", "mikrofon_usb", new Money(5999, Currency::EUR)),
            new Product("Smartwatch", "smartwatch", new Money(14999, Currency::EUR)),
            new Product("Bluetooth Lautsprecher", "bluetooth_lautsprecher", new Money(4499, Currency::EUR)),
            new Product("Router WLAN 6", "router_wlan_6", new Money(12999, Currency::EUR)),
            new Product("Over-Ear Kopfhörer Studio", "over_ear_kopfhoerer_studio", new Money(12999, Currency::EUR)),
            new Product("In-Ear Kopfhörer Sport", "in_ear_kopfhoerer_sport", new Money(3499, Currency::EUR)),
            new Product("Gaming-Headset 7.1", "gaming_headset_7_1", new Money(7999, Currency::EUR)),
            new Product("Noise-Cancelling Kopfhörer", "noise_cancelling_kopfhoerer", new Money(24999, Currency::EUR)),
            new Product("Vinyl-Plattenspieler", "vinyl_plattenspieler", new Money(15999, Currency::EUR)),
            new Product("Soundbar 2.1", "soundbar_2_1", new Money(9999, Currency::EUR)),
            new Product("Smart-TV 55 Zoll", "smart_tv_55_zoll", new Money(59999, Currency::EUR)),
            new Product("Smart-TV 65 Zoll", "smart_tv_65_zoll", new Money(89999, Currency::EUR)),
            new Product("Smart-TV 75 Zoll", "smart_tv_75_zoll", new Money(109999, Currency::EUR)),

        ];

        $reflection = new \ReflectionProperty(Product::class, 'id');
        foreach ($products as $fakeId => $product) {
            $reflection->setValue($product, $fakeId);
        }

        return $products;
    }
}
