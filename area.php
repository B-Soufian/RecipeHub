<?php 
    if(!isset($_GET["ar"])){
        header("location:areas.php");
        exit;
    }

    $ar = $_GET["ar"];
    $apiUrl = "https://www.themealdb.com/api/json/v1/1/filter.php?a=$ar";
    $cacheFile = "cache/actegorie_{$ar}.json";
    $cacheTime = 3600; 

    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
        $response = file_get_contents($cacheFile);
    }
    else {
        $response = file_get_contents($apiUrl);
        file_put_contents($cacheFile, $response);
    }
    $data = json_decode($response ,true);
    $meals = $data["meals"];

    if(isset($_GET["name"])){
        $meal = $_GET["name"];
        $srurl = "www.themealdb.com/api/json/v1/1/search.php?s=$meal";

    }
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

     <div class="container py-3">
        <nav aria-label="breadcrumb my-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item "><a class="break" href="index.php">Home</a></li>
                <li class="breadcrumb-item "><a class="break" href="areas.php" >Areas</a></li>
                <li class="breadcrumb-item fw-bold"><a class="break" href="#"><?php echo $ar ?></a></li>
            </ol>
        </nav>
        <div class="my-3">
            <h2 class="fw-bold"><?php echo $ar ?> Area</h2>
            <div class="mb-3 d-flex gap-4 ser">
                <div class="input-group mb-3 w-100">
                    <input id="searchInput" type="text" class="form-control py-2" placeholder="Search for any recipe...">
                    <button id="searchBtn" class="btn btn-primary" type="button">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </div>  

            <div>
                <div id="searchResults"  class="row">
                    <?php foreach($meals as $meal){ ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 ">
                        <div class="category-card scroll">
                            <img class="img-desh" src="<?php echo $meal["strMealThumb"]; ?>/medium" alt="<?php echo $cat; ?>" >
                            <h5 class="mt-2">
                                <?php if(strlen($meal["strMeal"]) > 18 ){
                                    echo substr($meal["strMeal"], 0, 18) . "..."; }
                                    else{
                                        echo $meal["strMeal"];
                                    }
                                ?>
                            </h5>
                            <a href="recipe.php?meal=<?php echo $meal["idMeal"]; ?>" class="btn btn-outline-primary">View Recipes</a>
                        </div>
                    </div>
                    <?php }?>
                </div>
            </div>
        </div>
     </div>
             <?php include("inc/footer.php") ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<script>
const area = "<?php echo addslashes($ar); ?>";
const input = document.getElementById('searchInput');
const btn = document.getElementById('searchBtn');
const results = document.getElementById('searchResults');

const initialHTML = results.innerHTML;

function renderMeals(meals) {
  if (!meals || meals.length === 0) {
    results.innerHTML = '<p class="text-muted">No recipes found.</p>';
    return;
  }
  results.innerHTML = meals.map(m => `
    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
      <div class="category-card scroll">
        <img src="${m.strMealThumb}" alt="${m.strMeal}">
        <h5 class="mt-2">${m.strMeal}</h5>
        <a href="recipe.php?meal=${m.idMeal}" class="btn btn-outline-primary">View Recipe</a>
      </div>
    </div>
  `).join('');
}

async function searchMeals(query) {
  if (!query || query.trim() === "") {
    results.innerHTML = initialHTML; 
    return;
  }
  try {
    const r = await fetch(`https://www.themealdb.com/api/json/v1/1/search.php?s=${encodeURIComponent(query)}`);
    const data = await r.json();
    let meals = data.meals || [];
    meals = meals.filter(m => m.strArea === area);
    renderMeals(meals);
  } catch (e) {
    console.error(e);
    results.innerHTML = '<p class="text-danger">Error fetching recipes.</p>';
  }
}

let timer;
input.addEventListener('input', () => {
  clearTimeout(timer);
  timer = setTimeout(() => searchMeals(input.value), 300);
});

btn.addEventListener('click', () => searchMeals(input.value));
</script>
