<?php

/**
 * Lớp Product - Định nghĩa đối tượng sản phẩm
 */
class Product
{
    private int $id;
    private string $name;
    private float $price;
    private string $category;

    public function __construct(int $id, string $name, float $price, string $category)
    {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->category = $category;
    }

    // Getters
    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    // Setters
    public function setPrice(float $price): void
    {
        $this->price = $price;
    }

    /**
     * Tạo bản sao của sản phẩm với giá mới
     */
    public function withPrice(float $newPrice): Product
    {
        return new Product($this->id, $this->name, $newPrice, $this->category);
    }

    /**
     * Hiển thị thông tin sản phẩm
     */
    public function __toString(): string
    {
        return sprintf(
            "ID: %d | Tên: %s | Giá: %s VND | Danh mục: %s",
            $this->id,
            $this->name,
            number_format($this->price, 0, ',', '.'),
            $this->category
        );
    }
}

/**
 * Lọc sản phẩm theo danh mục
 * 
 * @param Product[] $products Danh sách sản phẩm
 * @param string $categoryName Tên danh mục cần lọc
 * @return Product[] Danh sách sản phẩm thuộc danh mục
 */
function filterProductsByCategory(array $products, string $categoryName): array
{
    if (empty($categoryName)) {
        return $products;
    }
    $filteredProducts = [];
    foreach ($products as $product) {
        if (strtolower($product->getCategory()) === strtolower($categoryName)) {
            $filteredProducts[] = $product;
        }
    }
    return $filteredProducts;
}

/**
 * Áp dụng giảm giá cho tất cả sản phẩm
 * 
 * @param Product[] $products Danh sách sản phẩm
 * @param float $percent Phần trăm giảm giá (0-100)
 * @return Product[] Danh sách sản phẩm mới với giá đã giảm
 */
function applyDiscount(array $products, float $percent): array
{
    if ($percent < 0 || $percent > 100) {
        throw new InvalidArgumentException("Phần trăm giảm giá phải từ 0 đến 100");
    }

    $discountMultiplier = 1 - ($percent / 100);

    $discountedProducts = [];
    foreach ($products as $product) {
        $newPrice = $product->getPrice() * $discountMultiplier;
        $discountedProducts[] = $product->withPrice($newPrice);
    }
    return $discountedProducts;
}

// ==================== DEMO ====================

// 1. Tạo danh sách 5 sản phẩm
$products = [
    new Product(1, "iPhone 15 Pro Max", 34990000, "Điện thoại"),
    new Product(2, "Samsung Galaxy S24", 27990000, "Điện thoại"),
    new Product(3, "MacBook Pro M3", 52990000, "Laptop"),
    new Product(4, "Dell XPS 15", 42990000, "Laptop"),
    new Product(5, "AirPods Pro 2", 6490000, "Phụ kiện"),
    new Product(6, "Sony WH-1000XM5", 8490000, "Phụ kiện"),
];
echo '<pre>';
echo "\n========== DANH SÁCH TẤT CẢ SẢN PHẨM ==========\n";
foreach ($products as $product) {
    echo $product . "\n";
}

// 2. Lọc sản phẩm theo danh mục "Điện thoại"
echo "\n========== SẢN PHẨM DANH MỤC 'ĐIỆN THOẠI' ==========\n";
$phones = filterProductsByCategory($products, "Điện thoại");
foreach ($phones as $phone) {
    echo $phone . "\n";
}

// 3. Lọc sản phẩm theo danh mục "Laptop"
echo "\n========== SẢN PHẨM DANH MỤC 'LAPTOP' ==========\n";
$laptops = filterProductsByCategory($products, "Laptop");
foreach ($laptops as $laptop) {
    echo $laptop . "\n";
}

// 4. Áp dụng giảm giá 20% cho tất cả sản phẩm
echo "\n========== SẢN PHẨM SAU KHI GIẢM GIÁ 20% ==========\n";
$discountedProducts = applyDiscount($products, percent: 20);
foreach ($discountedProducts as $product) {
    echo $product . "\n";
}
echo '</pre>';