<?php

require_once __DIR__ . '/includes/scripts/database.php';

$connection = getConnection();

$id = $_GET['id'] ?? null;

if ($id === null) {
    http_response_code(404);
    echo '<a href="index.php">Go home</a>';
    exit('Error! Book not found');
}

$queryResult = mysqli_query($connection, 'SELECT * FROM books WHERE id = ' . $id . ';');

$book = mysqli_fetch_assoc($queryResult);

if (!$book) {
    http_response_code(404);
    echo '<a href="index.php">Go home</a><br>';
    exit('Error! Book not found');
}

$bookId = $book['id'];

$genresResult = mysqli_query($connection, 'SELECT genres.name FROM genres INNER JOIN book_genre ON genres.id = book_genre.genre_id WHERE book_genre.book_id = ' . $bookId . ';');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $book['title']; ?> - The Horus Heresy</title>
    <link rel="stylesheet" href="css/grid.css">
    <link rel="stylesheet" href="css/main.css">
</head>

    <body>
        <header id="main-header">
            <div class="grid-con center-grid-con">
                <a href="index.php" class="col-span-full" id="brand">
                    The Horus Heresy
                </a>
            </div>
        </header>

        <main>
            <div class="grid-con center-grid-con">
                <a href="index.php" id="back-link" class="col-span-full">
                    Back to Books
                </a>
            </div>

            <section id="book-details" class="grid-con center-grid-con">
                <h1 class="col-span-full">
                    <?php echo $book['title']; ?>
                </h1>

                <div id="book-image" class="col-span-full m-col-span-5 l-col-span-4">
                    <img
                        src="<?php echo $book['image']; ?>"
                        srcset="<?php echo $book['thumbnail']; ?> 300w,
                                <?php echo $book['image']; ?> 800w"
                        sizes="(min-width: 1200px) 400px, (min-width: 768px) 40vw, 90vw"
                        alt="<?php echo $book['title']; ?> book cover">
                </div>

                <div id="book-info" class="col-span-full m-col-span-7 l-col-span-8">
                    <p class="book-author">
                        By <?php echo $book['author']; ?>
                    </p>

                    <h2>Synopsis</h2>
                    <p class="book-synopsis">
                        <?php echo $book['synopsis']; ?>
                    </p>

                    <h2>Genres</h2>
                    <ul id="genre-list">
                        <?php while ($genre = mysqli_fetch_assoc($genresResult)) { ?>
                            <li>
                                <?php echo $genre['name']; ?>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </section>
        </main>

        <footer id="main-footer">
            <div class="grid-con center-grid-con">
                <p class="col-span-full">
                    &copy; 2026 Nicholas Slack
                </p>
            </div>
        </footer>
    </body>
</html>