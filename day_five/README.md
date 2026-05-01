# Product Catalog Dashboard

## Steps

1. Open the project folder:

```bash
cd /Users/ehdaaabdallah/Desktop/Desktop/iti/PHP/day_five
```

2. Start the PHP development server:

```bash
php -S localhost:8000
```

3. Open this URL in the browser:

```text
http://localhost:8000
```

## What The Page Does

- Calls `https://dummyjson.com/products?limit=12`.
- Reads the `products` array from the API response.
- Displays each product title, description, price, rating, and thumbnail.
- Makes each product title and thumbnail clickable.
- Opens `product.php?id={id}` for the selected product.
- Calls `https://dummyjson.com/products/{id}` on the details page.
- Displays title, description, price, discount, rating, stock, brand, category, and thumbnail.
- Shows fallback sample products if the API is unavailable.
