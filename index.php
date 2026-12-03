<?php

require_once __DIR__ . '/includes/scripts/database.php';

$connection = getConnection();

$queryResult = mysqli_query($connection, 'SELECT * FROM books ORDER BY id;');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Horus Heresy Books</title>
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
            <section id="intro" class="grid-con center-grid-con">
                <h1 class="col-span-full">The Horus Heresy Book List</h1>
                <p class="col-span-full">
                    Explore the opening ten books of the Horus Heresy series.
                    Read about the epic backstory of Warhammer 40,000, set 10,000 years in the past.
                </p>
            </section>

            <section id="book-list" class="grid-con center-grid-con">
                <h2 class="col-span-full">Explore the Books</h2>

                <?php while ($book = mysqli_fetch_array($queryResult)): ?>
                    <article class="book-card col-span-full m-col-span-6 l-col-span-4">
                        <img
                            src="<?php echo $book['thumbnail']; ?>"
                            srcset="<?php echo $book['thumbnail']; ?> 300w,
                                    <?php echo $book['image']; ?> 800w"
                            sizes="(min-width: 1200px) 350px, (min-width: 768px) 45vw, 90vw"
                            alt="<?php echo $book['title']; ?> book cover">

                        <h3>
                            <a href="details.php?id=<?php echo $book['id']; ?>">
                                <?php echo $book['title']; ?>
                            </a>
                        </h3>

                        <p class="book-author">
                            By <?php echo $book['author']; ?>
                        </p>

                        <p class="book-description">
                            <?php echo $book['description']; ?>
                        </p>
                    </article>

                <?php endwhile; ?>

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