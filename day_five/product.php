<?php
const PRODUCT_API_BASE_URL = 'https://dummyjson.com/products/';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function fetchProduct(int $id): array
{
    $url = PRODUCT_API_BASE_URL . $id;
    $json = null;
    $error = null;

    if ($id <= 0) {
        return [
            'product' => null,
            'error' => 'Invalid product id.',
        ];
    }

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
        ]);

        $json = curl_exec($ch);
        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($json === false || $statusCode < 200 || $statusCode >= 300) {
            $error = 'Could not load this product from the API.';
            $json = null;
        }

        unset($ch);
    } else {
        $context = stream_context_create([
            'http' => ['timeout' => 10],
        ]);

        $json = @file_get_contents($url, false, $context);
        if ($json === false) {
            $error = 'Could not load this product from the API.';
            $json = null;
        }
    }

    if ($json !== null) {
        $product = json_decode($json, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($product) && isset($product['id'])) {
            return [
                'product' => $product,
                'error' => null,
            ];
        }

        $error = 'The API returned invalid product data.';
    }

    return [
        'product' => null,
        'error' => $error ?? 'Product details are unavailable.',
    ];
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$result = fetchProduct($id);
$product = $result['product'];
$error = $result['error'];

$title = $product ? (string)($product['title'] ?? 'Untitled product') : 'Product Details';
$description = $product ? (string)($product['description'] ?? 'No description available.') : '';
$price = $product ? (float)($product['price'] ?? 0) : 0;
$discount = $product ? (float)($product['discountPercentage'] ?? $product['discount'] ?? 0) : 0;
$rating = $product ? (float)($product['rating'] ?? 0) : 0;
$stock = $product ? (int)($product['stock'] ?? 0) : 0;
$brand = $product ? (string)($product['brand'] ?? 'Not available') : '';
$category = $product ? (string)($product['category'] ?? 'Not available') : '';
$thumbnail = $product ? (string)($product['thumbnail'] ?? '') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page">
        <header class="page-header detail-header">
            <a href="index.php" class="back-link">Back to products</a>
            <h1><?php echo e($title); ?></h1>
        </header>

        <?php if ($error): ?>
            <div class="alert">
                <?php echo e($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($product): ?>
            <section class="product-detail">
                <div class="detail-image-wrap">
                    <?php if ($thumbnail): ?>
                        <img src="<?php echo e($thumbnail); ?>" alt="<?php echo e($title); ?>" class="detail-image">
                    <?php else: ?>
                        <div class="detail-image detail-image-empty">No image</div>
                    <?php endif; ?>
                </div>

                <div class="detail-content">
                    <p class="detail-description"><?php echo e($description); ?></p>

                    <dl class="details-list">
                        <div>
                            <dt>Price</dt>
                            <dd>$<?php echo e(number_format($price, 2)); ?></dd>
                        </div>
                        <div>
                            <dt>Discount</dt>
                            <dd><?php echo e(number_format($discount, 2)); ?>%</dd>
                        </div>
                        <div>
                            <dt>Rating</dt>
                            <dd><?php echo e(number_format($rating, 2)); ?></dd>
                        </div>
                        <div>
                            <dt>Stock</dt>
                            <dd><?php echo e((string)$stock); ?></dd>
                        </div>
                        <div>
                            <dt>Brand</dt>
                            <dd><?php echo e($brand); ?></dd>
                        </div>
                        <div>
                            <dt>Category</dt>
                            <dd><?php echo e($category); ?></dd>
                        </div>
                    </dl>
                </div>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
