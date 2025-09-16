<?php
    $apiUrl = "https://www.themealdb.com/api/json/v1/1/list.php?a=list";
    $cacheFile = "cache/areas.json";
    $cacheTime = 3600; 

    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
        $response = file_get_contents($cacheFile);
    }
    else {
        $response = file_get_contents($apiUrl);
        file_put_contents($cacheFile, $response);
    }

    $data = json_decode($response, true);
    $areas = $data['meals'];
?>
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

    <div class="py-4 cuisines">
                <div class="container ">
                    <div class="my-1">
                        <div class="col-md-7 mx-auto text-center">
                            <span class="chef-icon mb-4"><i class="fa-regular fa-hat-chef"></i></span>
                            <h1 class="my-2 fw-bold">Browse All Areas</h1>
                            <p class="my-3 " style="color: rgba(0, 0, 0, 0.535);">Explore authentic recipes from 29 countries and regions around the world. Discover new flavors and traditional cooking techniques.</p>
                            <div class="input-group mb-3 w-50 mx-auto ">
                                <button class="btn btn-primary" type="button"><i class="fa-solid fa-magnifying-glass"></i></button>
                                <input type="text" class="form-control py-2 w" placeholder="Search area">
                            </div>
                        </div> 
                    </div>
                    <div class="row gap-2 justify-content-center ">
                    <?php foreach ($areas as $area) {
                        $name = $area['strArea'];
                        $initials = strtoupper(substr($name, 0, 2));
                    ?>
                        <div class="col-md-2 col-4 text-center my-1 scroll">
                             <a href="area.php?ar=<?php echo urlencode($area["strArea"]) ?>" class="d-block shadow-sm rounded p-3 bg-light car-area text-decoration-none text-dark py-4">
                                <span class="fw-bold fs-5"><?php echo $initials ?></span>
                                <p class="fw-medium mb-0 text-dark"><?php echo $name ?></p>
                            </a>
                        </div>
                    <?php } ?>
                    </div>
                </div>
    </div>
        <?php include("inc/footer.php") ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>