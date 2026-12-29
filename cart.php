
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech Essentials | Shopping Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Tech Essentials</h1>
    <nav>
        <a href="index.php">Catalog</a>
        <a href="cart.php">Shopping Cart</a>
    </nav>
</header>

<section class="hero">
    <h2>Your Shopping Cart</h2>
    <p>Review your selected products before checkout.</p>
</section>

<main class="container">

    <h2>Cart Items</h2>

    <table class="cart-table">
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Product Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="5">Your shopping cart is empty.</td>
            </tr>
        </tbody>
    </table>

    <div class="order-summary">
        <h2>Order Summary</h2>
        <p>Subtotal: $0.00</p>
        <p>Tax (5%): $0.00</p>
        <p>Shipping & Handling (10%): $0.00</p>
        <hr>
        <h3>Order Total: $0.00</h3>

        <button disabled>Check Out</button>
        <a class="btn" href="index.php">Continue Shopping</a>
    </div>

    <p class="notice">
        Shopping cart and checkout functionality are under development.
    </p>

</main>

<footer>
    <p>&copy; 2026 Tech Essentials | Developed by Anosha Naseri</p>
    <p>SDC310L Course Project</p>
</footer>

</body>
</html>
