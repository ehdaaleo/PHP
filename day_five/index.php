<?php
const PRODUCTS_API_URL = 'https://dummyjson.com/products?limit=12';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function fetchProducts(string $url): array
{
    $json = null;
    $error = null;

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
            $error = 'Could not load products from the API.';
            $json = null;
        }

        unset($ch);
    } else {
        $context = stream_context_create([
            'http' => ['timeout' => 10],
        ]);

        $json = @file_get_contents($url, false, $context);
        if ($json === false) {
            $error = 'Could not load products from the API.';
            $json = null;
        }
    }

    if ($json !== null) {
        $data = json_decode($json, true);
        if (json_last_error() === JSON_ERROR_NONE && isset($data['products']) && is_array($data['products'])) {
            return [
                'products' => $data['products'],
                'error' => null,
            ];
        }

        $error = 'The API returned invalid product data.';
    }

    return [
        'products' => fallbackProducts(),
        'error' => $error ?? 'Products are shown from fallback data.',
    ];
}

function fallbackProducts(): array
{
    return [
        [
            'title' => 'Essence Mascara Lash Princess',
            'description' => 'A popular mascara known for volumizing and lengthening effects.',
            'price' => 9.99,
            'rating' => 2.56,
            'thumbnail' => 'https://cdn.dummyjson.com/product-images/beauty/essence-mascara-lash-princess/thumbnail.webp',
        ],
        [
            'title' => 'Eyeshadow Palette with Mirror',
            'description' => 'A versatile eyeshadow palette with a built-in mirror for easy application.',
            'price' => 19.99,
            'rating' => 2.86,
            'thumbnail' => 'https://cdn.dummyjson.com/product-images/beauty/eyeshadow-palette-with-mirror/thumbnail.webp',
        ],
        [
            'title' => 'Powder Canister',
            'description' => 'A finely milled setting powder designed to control shine.',
            'price' => 14.99,
            'rating' => 4.64,
            'thumbnail' => 'https://cdn.dummyjson.com/product-images/beauty/powder-canister/thumbnail.webp',
        ],
    ];
}

$result = fetchProducts(PRODUCTS_API_URL);
$products = $result['products'];
$error = $result['error'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Catalog Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page">
        <header class="page-header">
            <h1>Product Catalog Dashboard</h1>
        </header>

        <?php if ($error): ?>
            <div class="alert">
                <?php echo e($error); ?>
            </div>
        <?php endif; ?>

        <section class="products-grid" aria-label="Products">
            <?php foreach ($products as $product): ?>
                <?php
                    $id = (int)($product['id'] ?? 0);
                    $title = (string)($product['title'] ?? 'Untitled product');
                    $description = (string)($product['description'] ?? 'No description available.');
                    $price = (float)($product['price'] ?? 0);
                    $rating = (float)($product['rating'] ?? 0);
                    $thumbnail = (string)($product['thumbnail'] ?? '');
                    $detailsUrl = 'product.php?id=' . $id;
                ?>
                <article class="product-card">
                    <div class="product-image-wrap">
                        <?php if ($thumbnail): ?>
                            <a href="<?php echo e($detailsUrl); ?>" class="product-image-link">
                                <img src="<?php echo e($thumbnail); ?>" alt="<?php echo e($title); ?>" class="product-image">
                            </a>
                        <?php else: ?>
                            <div class="product-image product-image-empty">No image</div>
                        <?php endif; ?>
                    </div>

                    <div class="product-info">
                        <h2 class="product-title">
                            <a href="<?php echo e($detailsUrl); ?>"><?php echo e($title); ?></a>
                        </h2>
                        <p class="product-description"><?php echo e($description); ?></p>
                        <p class="product-price">$<?php echo e(number_format($price, 2)); ?></p>
                        <p class="product-rating">Rating: <?php echo e(number_format($rating, 2)); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>
