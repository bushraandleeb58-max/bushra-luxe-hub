<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="style.css">
    <style>
        /* 1. General Setup */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #7c5050, rgb(26, 25, 24);
            transition: background-color 0.5s;
        }

        /* 2. Menu Button (Hamburger) */
        .menu-btn {
            font-size: 30px;
            cursor: pointer;
            padding: 20px;
            color: #333;
            display: inline-block;
        }

        /* 3. The Drawer (Side Menu) */
        .drawer {
            height: 100%;
            width: 0;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #333;
            overflow-x: hidden;
            transition: 0.5s;
            padding-top: 60px;
            z-index: 1000;
        }

        .drawer a {
            padding: 15px 25px;
            text-decoration: none;
            font-size: 20px;
            color: #ffc0cb;
            /* Aapki pasand ka color */
            display: block;
            transition: 0.3s;
        }

        .drawer a:hover {
            color: #fff;
            background-color: #8b008b;
        }

        /* --- Cards Layout --- */
        .container {
            max-width: 1000px;
            margin: 50px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-10px);
        }

        .card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .card h3 {
            color: #8b008b;
            margin-bottom: 10px;
        }

        /* 4. Main Content Styling */
        .content {
            padding: 40px;
            text-align: center;
            color: #333;
        }

        .content h1 {
            font-size: 40px;
            margin-bottom: 20px;
            color: #8b008b;
        }

        .content p {
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto;
        }

        /* 5. List Styling (For Services page) */
        .content ul {
            list-style-type: none;
            margin-top: 20px;
        }

        .content ul li {
            font-size: 18px;
            padding: 10px;
            background: #9c8888;
            margin: 5px auto;
            width: 200px;
            border-radius: 5px;
            border-left: 5px solid #8b008b;
        }
    </style>
</head>


<body>
    <div id="drawer" class="drawer">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="services.php">Services</a>
        <a href="contact.php">Contact</a>
    </div>

    <div class="content">
        <h1>Our Services</h1>
        <ul>
            <li>Web Development</li>
            <li>E-commerce Solutions</li>
            <li>UI/UX Design</li>
        </ul>
    </div>

    <div class="container">
        <!-- Card 1 -->
        <div class="card">
            <img src="web development img.jpg" alt="Web Development">
            <h3>Web Development</h3>
            <p>I build custom, responsive websites from scratch, focusing on backend functionality using PHP and MySQL.
            </p>
        </div>

        <!-- Card 2 -->
        <div class="card">
            <img src="ecomerce store img.jpg" alt="E-commerce Solutions">
            <h3>E-commerce Store</h3>
            <p>Specialized in launching online boutiques with optimized product cards, contact systems, and retail flow.
            </p>
        </div>

        <!-- Card 3 -->
        <div class="card">
            <img src="desgin img.jpg" alt="Interactive UI">
            <h3>Interactive UI/UX</h3>
            <p>Enhancing user experience with modern design elements, including dark mode, carousels, and responsive
                layouts.</p>
        </div>
    </div>

    <div class="content" style="background: #fff; margin-top: 20px;">
        <h2>Global Delivery Info</h2>
        <p>Hum puri duniya mein shipping karte hain!</p>
        <div class="container">
            <div class="card">
                <h3>Shipping Partners</h3>
                <p>DHL, FedEx, aur TCS ke zariye fast delivery.</p>
            </div>
            <div class="card">
                <h3>Delivery Time</h3>
                <p>International orders: 7-10 working days.</p>
            </div>
        </div>
    </div>

    <!-- `contact.html` ke andar container mein ye add karein -->
    <div class="container">
        <div class="card">
            <h3>Payment Methods</h3>
            <img src="new img.png" alt="Payment Options" style="width: 80%; height: auto;">
            <p>Credit Card, PayPal, JazzCash, EasyPaisa.</p>
        </div>

        <!-- Saath mein dusre cards bhi rakhein -->
        <div class="card">
            <h3>Shipping</h3>
            <p>Worldwide delivery via DHL & FedEx.</p>
        </div>
    </div>

    <script>
        function toggleMenu() {
            var drawer = document.getElementById("drawer");
            drawer.style.width = (drawer.style.width === "250px") ? "0" : "250px";
        }
    </script>




</body>

</html>