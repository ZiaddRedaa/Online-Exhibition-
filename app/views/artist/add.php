<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Artwork</title>
    <link rel="icon" type="image/png" href="../../../public/assets/img/icon.png">
    
    <link rel="stylesheet" href="../../../public/assets/css/artist.css">
</head>
<body>
    <?php
        include_once dirname(__DIR__, 2) . '/helpers/Auth.php';
        include_once dirname(__DIR__, 2) . '/models/Artist.php';
        include_once dirname(__DIR__, 2) . '/models/Tag.php';
        include_once dirname(__DIR__, 2) . '/models/Category.php';
        include_once dirname(__DIR__, 2) . '/models/ArtworkTag.php';
        if (!Auth::role("artist")){
            header("Location: ../error/index.php") ; 
        }
        $artist = Auth::user();
        $art = new Artist();
        $tagModel = new Tag();
        $cat = new Category();
        $artworkTagModel = new ArtworkTag();
        $tagsAlert = '';
    ?>
    <nav>
        <div class="logo"><h2>Hello <?php echo $artist['name']; ?></h2></div>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="../auth/login.php">Logout</a></li>
        </ul>
    </nav>
    <div class="container">
        <a href="index.php" class="btn">&larr; Back to Dashboard</a>
        <div class="form-card">
            <h2>Post New Artwork</h2>
            <form action="" method="POST" >
                <div class="form-grid">
                    
                    <div>
                        <div class="form-group">
                            <label>Title <span class="required">*</span></label>
                            <input type="text" name="title" required>
                        </div>
                        <div class="form-group">
                            <label>Category <span class="required">*</span></label>
                            <input type="text" name="category" required>
                        </div>
                        <div class="form-group">
                            <label>Start Price ($) <span class="required">*</span></label>
                            <input type="number" name="initial_price" step="0.01" min="0" required>
                        </div>
                    </div>
                    
                    <div>
                        <div class="form-group">
                            <label>Auction Start <span class="required">*</span></label>
                            <input type="datetime-local" name="start_date" required>
                        </div>
                        <div class="form-group">
                            <label>Auction End <span class="required">*</span></label>
                            <input type="datetime-local" name="end_date" required>
                        </div>
                        <div class="form-group">
                            <label>Image Upload <span class="required">*</span></label>
                            <input type="file" name="imagee" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description <span class="required">*</span></label>
                    <textarea name="description" rows="4" required placeholder="Enter artwork description..."></textarea>
                </div>
                <div class="form-group">
                    <label>Tags <span class="required">*</span></label>
                    <div id="tags-container">
                        <div class="tag-input-group">
                            <input type="text" class="tag-input" placeholder="Enter a tag" name="tags[]">
                            <button type="button" class="btn-add-tag plus" style="border: none; font-size: 18px;line-height: 18px;padding: 6px 10px;background-color: var(--secondary-color);border: none;color: white;margin-top: 5px;padding-right: 5px;padding-left: 5px;">+</button>
                        </div>
                    </div>
                    <small>Add one or more tags for your artwork</small>
                </div>
                <button type="submit" class="btn btn-primary">Post Artwork</button>
            </form>
        </div>
    </div>
    <footer>
        <p>Copyright &copy; 2025 ArtAuction System</p>
    </footer>
    <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'];
            $category = $_POST['category'];
            $initial_price = $_POST['initial_price'];
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
            $image = $_POST['imagee'];
            $description = $_POST['description'];
            $tags = $_POST['tags'] ?? [];
            $categoryy = $cat->getAllcategory();
            $categoryId = null;
            foreach ($categoryy as $catt) {
                if (strtolower($catt['name']) === strtolower($category)) {
                    $categoryId = $catt['id'];
                    break;
                }
            }
            $idcat  = null;
            if (!$categoryId) {
                $cat->createcategory($category);
                $idcat = $cat->lastInsertId();
            }
            else {
                $idcat = $categoryId;
            }
            $art->postArtwork($artist["national_id"], $title, $description, $initial_price, $start_date, $end_date, $image, $idcat);
            $artworkId = $art->lastInsertId();
            $allTags = $tagModel->getAllTags();
            foreach ($tags as $tagName) {
                $tagId = null;
                // Check if tag exists
                foreach ($allTags as $tag) {
                    if (strtolower($tag['name']) === strtolower($tagName)) {
                        $tagId = $tag['id'];
                        break;
                    }
                }
                if (!$tagId) {
                    $tagModel->createTag($tagName);
                    $tagId = $tagModel->lastInsertId();
                    $artworkTagModel->addTagToArtwork($artworkId, $tagId);
                }
                else {
                    $artworkTagModel->addTagToArtwork($artworkId, $tagId);
                }
            }
        }
    ?>
    <!-- <script src="../../../public/assets/js/artist.js"></script> -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tagsContainer = document.getElementById('tags-container');
            tagsContainer.addEventListener('click', function(e) {
                if (e.target.classList.contains('btn-add-tag')) {
                    e.preventDefault();
                    const newTagGroup = document.createElement('div');
                    newTagGroup.className = 'tag-input-group';
                    newTagGroup.innerHTML = `
                        <input type="text" class="tag-input" placeholder="Enter a tag" name="tags[]">
                        <button type="button" class="btn-remove-tag" style="border: none; font-size: 18px;
                        line-height: 18px;
                        padding: 6px 10px;
                        background-color: var(--secondary-color);
                        border: none;
                        color: white;
                        margin-top: 5px;
                        padding-right: 5px;
                        padding-left: 5px;">−</button>
                    `;
                    tagsContainer.appendChild(newTagGroup);
                }
                if (e.target.classList.contains('btn-remove-tag')) {
                    e.preventDefault();
                    e.target.parentElement.remove();
                }
            });
        });
    </script>
</body>
</html>