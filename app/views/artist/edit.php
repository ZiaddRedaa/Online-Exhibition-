<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artwork</title>
    <link rel="icon" type="image/png" href="../../../public/assets/img/icon.png">
    
    <link rel="stylesheet" href="../../../public/assets/css/artist.css">
</head>
<body>
    <?php
        include_once dirname(__DIR__, 2) . '/helpers/Auth.php';
        include_once dirname(__DIR__, 2) . '/models/Artist.php';
        include_once dirname(__DIR__, 2) . '/models/Tag.php';
        include_once dirname(__DIR__, 2) . '/models/Category.php';
        include_once dirname(__DIR__, 2) . '/models/Artwork.php';
        include_once dirname(__DIR__, 2) . '/models/ArtworkTag.php';
        if (!Auth::role("artist")){
            header("Location: ../error/index.php") ; 
        }
        $artist = Auth::user();
        $art = new Artist();
        $artworkModel = new Artwork();
        $tagModel = new Tag();
        $cat = new Category();
        $artworkTagModel = new ArtworkTag();
        $artwork_id = intval($_GET['i'] ?? 0);
        $artwork = $artworkModel->getArtworkById($artwork_id);
        $existingTags = $artworkTagModel->getTagsByArtwork($artwork_id);
        $existingTagNames = [];
        foreach ($existingTags as $tag) {
            $existingTagNames[] = $tag['name'];
        }
    ?>
    <nav>
        <div class="logo"><h2>Hello <?php echo htmlspecialchars($artist['name']); ?></h2></div>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="../auth/login.php">Logout</a></li>
        </ul>
    </nav>
        <?php
        $now = new DateTime();
        $startTime = new DateTime($artwork["start_time"]); 
        $endTime = new DateTime($artwork["end_time"]); 
        if ($endTime <= $now)  {
            
            echo "<script>
                alert('this was Ending ');
                window.location.href = 'index.php';
            </script>";
        }
        else if ($startTime <= $now ){
            echo "<script>
                alert('this is running now');
                window.location.href = 'index.php';
            </script>";
        }
    else{?>
    <div class="container">
        <a href="index.php" class="btn">&larr; Back to Dashboard</a>
        <div class="form-card">
            <h2>Edit Artwork</h2>
            <form action="" method="POST">
                <div class="form-grid">
                    <div>
                        <div class="form-group">
                            <label>Title <span class="required">*</span></label>
                            <input type="text" name="title" value="<?php echo htmlspecialchars($artwork['title']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Category <span class="required">*</span></label>
                            <input type="text" name="category" value="<?php echo htmlspecialchars($cat->getcategoryById($artwork['category_id'])['name'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Start Price ($) <span class="required">*</span></label>
                            <input type="number" name="initial_price" step="0.01" min="0" value="<?php echo htmlspecialchars($artwork['initial_price']); ?>" required>
                        </div>
                    </div>
                    
                    <div>
                        <div class="form-group">
                            <label>Auction Start <span class="required">*</span></label>
                            <input type="datetime-local" name="start_date" value="<?php echo htmlspecialchars(str_replace(' ', 'T', $artwork['start_time'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Auction End <span class="required">*</span></label>
                            <input type="datetime-local" name="end_date" value="<?php echo htmlspecialchars(str_replace(' ', 'T', $artwork['end_time'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Image Upload (Leave empty to keep current)</label>
                            <input type="file" name="image" accept="image/*">
                            <?php if (!empty($artwork['image_url'])) { ?>
                                <small class="text-muted">Current: <?php echo htmlspecialchars($artwork['image_url']); ?></small>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description <span class="required">*</span></label>
                    <textarea name="description" rows="4" required placeholder="Enter artwork description..."><?php echo htmlspecialchars($artwork['description']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Tags <span class="required">*</span></label>
                    <div id="tags-container">
                        <?php 
                        if (!empty($existingTagNames)) {
                            foreach ($existingTagNames as $index => $tagName) {
                        ?>
                                <div class="tag-input-group">
                                    <input type="text" class="tag-input" placeholder="Enter a tag" name="tags[]" value="<?php echo htmlspecialchars($tagName); ?>">
                                    <?php if ($index === 0) { ?>
                                        <button type="button" class="btn-add-tag plus" style="border: none; font-size: 18px; line-height: 18px; padding: 6px 10px; background-color: var(--secondary-color); border: none; color: white; margin-top: 5px; padding-right: 5px; padding-left: 5px;">+</button>
                                    <?php } else { ?>
                                        <button type="button" class="btn-remove-tag" style="border: none; font-size: 18px; line-height: 18px; padding: 6px 10px; background-color: #e74c3c; border: none; color: white; margin-top: 5px; padding-right: 5px; padding-left: 5px;">−</button>
                                    <?php } ?>
                                </div>
                        <?php 
                            }
                        } else {
                        ?>
                            <div class="tag-input-group">
                                <input type="text" class="tag-input" placeholder="Enter a tag" name="tags[]">
                                <button type="button" class="btn-add-tag plus" style="border: none; font-size: 18px; line-height: 18px; padding: 6px 10px; background-color: var(--secondary-color); border: none; color: white; margin-top: 5px; padding-right: 5px; padding-left: 5px;">+</button>
                            </div>
                        <?php } ?>
                    </div>
                    <small>Add one or more tags for your artwork</small>
                </div>
                <button type="submit" class="btn btn-primary">Update Artwork</button>
            </form>
        </div>
    </div>
    <footer>
        <p>Copyright &copy; 2025 ArtAuction System</p>
    </footer>
    <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize inputs
            $title = $_POST['title'] ;
            $category = $_POST['category'];
            $initial_price = $_POST['initial_price'];
            $start_date = $_POST['start_date'] ;
            $end_date = $_POST['end_date'] ;
            $description = $_POST['description'] ;
            $tags = $_POST['tags'] ;
            $image_url = $artwork['image_url']; 
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = dirname(__DIR__, 2) . '/public/assets/img';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0755, true);
                }
                $tmp = $_FILES['image']['tmp_name'];
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $fileName = uniqid('art_') . ($ext ? '.' . $ext : '');
                $dest = $uploadDir . '/' . $fileName;
                if (move_uploaded_file($tmp, $dest)) {
                    $image_url = 'public/assets/img/' . $fileName;
                }
            }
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
            } else {
                $idcat = $categoryId;
            }
            $start_date = str_replace('T', ' ', $start_date) . ':00';
            $end_date = str_replace('T', ' ', $end_date) . ':00';
            $art->update_post($artwork_id, $artist['national_id'], $title, $description, $initial_price, $start_date, $end_date, $image_url, $idcat);
            $artworkTagModel->deleteTagsByArtwork($artwork_id);
            $allTags = $tagModel->getAllTags();
            foreach ($tags as $tagName) {
                $tagName = trim($tagName);
                if ($tagName === '') continue;
                $tagId = null;
                foreach ($allTags as $tag) {
                    if (strtolower($tag['name']) === strtolower($tagName)) {
                        $tagId = $tag['id'];
                        break;
                    }
                }
                if (!$tagId) {
                    $tagModel->createTag($tagName);
                    $tagId = $tagModel->lastInsertId();
                }
                $artworkTagModel->addTagToArtwork($artwork_id, $tagId);
            }
            echo "<script>alert('Artwork updated successfully'); window.location.href='index.php';</script>";
        }
        }?>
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
                        <button type="button" class="btn-remove-tag" style="border: none; font-size: 18px; line-height: 18px; padding: 6px 10px; background-color: #e74c3c; border: none; color: white; margin-top: 5px; padding-right: 5px; padding-left: 5px;">−</button>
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
