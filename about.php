<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RecipeHub - Discover Amazing Recipes</title>
    <link rel="stylesheet" href="styles/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"href="https://site-assets.fontawesome.com/releases/v6.5.1/css/all.css">
</head>
<body>
        <?php include("inc/header.php") ?>

        <div class="container text-center mt-5">
            <div class="col-md-7 mx-auto my-5">
                <span class="chef-icon mb-4 pop"><i class="fa-regular fa-hat-chef"></i></span>
                <h1 class="my-2 fw-bold pop">About RecipeHub</h1>
                <p class="my-3 pop " style="color: rgba(0, 0, 0, 0.535);">We're passionate about making cooking accessible, enjoyable, and delicious for everyone. Our mission is to connect food lovers worldwide through authentic recipes and culinary inspiration.</p>
            </div>
            <div class="w-75 mx-auto">
                <div class="row">
                    <div class="col-md-3 col-12 p-1">
                        <div class="card-about p-3 text-center up-down">
                            <span class="icon-about mb-3"><i class="fa-regular fa-utensils"></i></span>
                            <p class="p-0 m-0 number">10,000+</p>
                            <p class="p-0 m-0 about-card-title">Recipes</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-12 p-1">
                        <div class="card-about p-3 text-center up-down">
                            <span class="icon-about mb-3"><i class="fa-regular fa-users"></i></span>
                            <p class="p-0 m-0 number">50,000+</p>
                            <p class="p-0 m-0 about-card-title">Users</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-12 p-1">
                        <div class="card-about p-3 text-center up-down">
                            <span class="icon-about mb-3"><i class="fa-regular fa-earth-americas"></i></span>
                            <p class="p-0 m-0 number">25+</p>
                            <p class="p-0 m-0 about-card-title">Countries</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-12 p-1">
                        <div class="card-about p-3 text-center up-down">
                            <span class="icon-about mb-3 "><i class="fa-regular fa-award-simple"></i></span>
                            <p class="p-0 m-0 number">15+</p>
                            <p class="p-0 m-0 about-card-title">Categories</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <div class="container my-5 py-3">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2 class="mb-2">Our Story</h2>
                <div class="story pe-5 scroll" style="color: rgba(0, 0, 0, 0.5); ">
                    <p>
                        RecipeHub was born from a simple idea: everyone deserves access to delicious, authentic recipes from around the world. What started as a small collection of family recipes has grown into a comprehensive platform serving food lovers globally.
                    </p>
                    <p>
                        We believe that cooking is more than just preparing food—it's about creating connections, preserving traditions, and exploring new cultures. Every recipe on our platform tells a story and brings people together around the dinner table.
                    </p>
                    <p>
                        Today, we're proud to be the go-to destination for home cooks seeking inspiration, professional chefs looking for authentic techniques, and food enthusiasts eager to expand their culinary horizons.
                    </p>
                </div>
            </div>
            <div class="col-12 col-md-6 py-4">
                <img src="https://images.pexels.com/photos/1640777/pexels-photo-1640777.jpeg" width="100%" height="100%" class="shadow0sm rounded scroll" alt="">
            </div>
        </div>
    </div>
    
        <?php include("inc/footer.php") ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>