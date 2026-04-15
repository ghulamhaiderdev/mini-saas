<!DOCTYPE html>
<html>
<head>
    <title>New Product Created</title>
</head>
<body>
    <h1>New Product Added to Your Store</h1>
    <p>Hello,</p>
    <p>A new product has been successfully created in your store:</p>
    
    <ul>
        <li><strong>Name:</strong> {{ $product->name }}</li>
        <li><strong>Price:</strong> ${{ number_format($product->price, 2) }}</li>
        <li><strong>Category:</strong> {{ $product->category->name }}</li>
    </ul>

    <p>Thank you for using our SaaS Restaurant platform!</p>
</body>
</html>
