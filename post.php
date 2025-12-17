<?php
include_once('templates/header.php');

if (isset($_GET['id'])) {
    $postId = $_GET['id'];
    $currentPost;

    foreach ($posts as $post) {
        if ($post['id'] == $postId) {
            $currentPost = $post;
        }
    }
}

?>

<main id="post-container">

    <div class="content-container">
        <h1 id="main-title"><?= $currentPost['title'] ?></h1>
        <p id="post-description"><?= $currentPost['description'] ?></p>

        <div class="img-container">
            <img src="<?= $BASE_URL ?>img/<?= $currentPost['img'] ?>" alt="<?= $currentPost['title'] ?>">
        </div>

        <p class="post-content">
            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Voluptate cumque id pariatur repellat commodi velit dicta quaerat ullam vel natus. Corporis possimus alias, veritatis repellendus adipisci dolore amet quas quibusdam.
            Totam possimus voluptas labore! Impedit perferendis sapiente commodi rem numquam repudiandae voluptatibus quisquam laboriosam minus. Numquam consequuntur soluta libero, vitae adipisci, quisquam dolores ab a placeat distinctio fugiat accusamus ipsam!
            Necessitatibus in voluptate esse qui quod reprehenderit tempore incidunt ullam est veniam! Labore recusandae molestiae distinctio, ea error hic aspernatur delectus dignissimos ullam magni ratione, odit quia beatae amet qui!
            Earum beatae, voluptatum repellat adipisci facilis ea hic laboriosam pariatur cumque tempore vero dolor vitae, consequuntur voluptatibus ad! Illum, beatae. Aspernatur, sunt voluptatum in assumenda illum dignissimos consequuntur! Nostrum, quisquam?
            Voluptate excepturi est suscipit quos quam cum non deleniti nostrum alias possimus, illo mollitia quis, vitae, et architecto officia explicabo. Explicabo iusto, saepe voluptatibus sint unde eius itaque molestiae quisquam.
            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Voluptate cumque id pariatur repellat commodi velit dicta quaerat ullam vel natus. Corporis possimus alias, veritatis repellendus adipisci dolore amet quas quibusdam.
            Totam possimus voluptas labore! Impedit perferendis sapiente commodi rem numquam repudiandae voluptatibus quisquam laboriosam minus. Numquam consequuntur soluta libero, vitae adipisci, quisquam dolores ab a placeat distinctio fugiat accusamus ipsam!
            Necessitatibus in voluptate esse qui quod reprehenderit tempore incidunt ullam est veniam! Labore recusandae molestiae distinctio, ea error hic aspernatur delectus dignissimos ullam magni ratione, odit quia beatae amet qui!
            Earum beatae, voluptatum repellat adipisci facilis ea hic laboriosam pariatur cumque tempore vero dolor vitae, consequuntur voluptatibus ad! Illum, beatae. Aspernatur, sunt voluptatum in assumenda illum dignissimos consequuntur! Nostrum, quisquam?
            Voluptate excepturi est suscipit quos quam cum non deleniti nostrum alias possimus, illo mollitia quis, vitae, et architecto officia explicabo. Explicabo iusto, saepe voluptatibus sint unde eius itaque molestiae quisquam.
            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Voluptate cumque id pariatur repellat commodi velit dicta quaerat ullam vel natus. Corporis possimus alias, veritatis repellendus adipisci dolore amet quas quibusdam.
            Totam possimus voluptas labore! Impedit perferendis sapiente commodi rem numquam repudiandae voluptatibus quisquam laboriosam minus. Numquam consequuntur soluta libero, vitae adipisci, quisquam dolores ab a placeat distinctio fugiat accusamus ipsam!
            Necessitatibus in voluptate esse qui quod reprehenderit tempore incidunt ullam est veniam! Labore recusandae molestiae distinctio, ea error hic aspernatur delectus dignissimos ullam magni ratione, odit quia beatae amet qui!
            Earum beatae, voluptatum repellat adipisci facilis ea hic laboriosam pariatur cumque tempore vero dolor vitae, consequuntur voluptatibus ad! Illum, beatae. Aspernatur, sunt voluptatum in assumenda illum dignissimos consequuntur! Nostrum, quisquam?
            Voluptate excepturi est suscipit quos quam cum non deleniti nostrum alias possimus, illo mollitia quis, vitae, et architecto officia explicabo. Explicabo iusto, saepe voluptatibus sint unde eius itaque molestiae quisquam.
        </p>

        <p class="post-content">
            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Voluptate cumque id pariatur repellat commodi velit dicta quaerat ullam vel natus. Corporis possimus alias, veritatis repellendus adipisci dolore amet quas quibusdam.
            Totam possimus voluptas labore! Impedit perferendis sapiente commodi rem numquam repudiandae voluptatibus quisquam laboriosam minus. Numquam consequuntur soluta libero, vitae adipisci, quisquam dolores ab a placeat distinctio fugiat accusamus ipsam!
            Necessitatibus in voluptate esse qui quod reprehenderit tempore incidunt ullam est veniam! Labore recusandae molestiae distinctio, ea error hic aspernatur delectus dignissimos ullam magni ratione, odit quia beatae amet qui!
            Earum beatae, voluptatum repellat adipisci facilis ea hic laboriosam pariatur cumque tempore vero dolor vitae, consequuntur voluptatibus ad! Illum, beatae. Aspernatur, sunt voluptatum in assumenda illum dignissimos consequuntur! Nostrum, quisquam?
            Voluptate excepturi est suscipit quos quam cum non deleniti nostrum alias possimus, illo mollitia quis, vitae, et architecto officia explicabo. Explicabo iusto, saepe voluptatibus sint unde eius itaque molestiae quisquam.
            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Voluptate cumque id pariatur repellat commodi velit dicta quaerat ullam vel natus. Corporis possimus alias, veritatis repellendus adipisci dolore amet quas quibusdam.
            Totam possimus voluptas labore! Impedit perferendis sapiente commodi rem numquam repudiandae voluptatibus quisquam laboriosam minus. Numquam consequuntur soluta libero, vitae adipisci, quisquam dolores ab a placeat distinctio fugiat accusamus ipsam!
            Necessitatibus in voluptate esse qui quod reprehenderit tempore incidunt ullam est veniam! Labore recusandae molestiae distinctio, ea error hic aspernatur delectus dignissimos ullam magni ratione, odit quia beatae amet qui!
            Earum beatae, voluptatum repellat adipisci facilis ea hic laboriosam pariatur cumque tempore vero dolor vitae, consequuntur voluptatibus ad! Illum, beatae. Aspernatur, sunt voluptatum in assumenda illum dignissimos consequuntur! Nostrum, quisquam?
            Voluptate excepturi est suscipit quos quam cum non deleniti nostrum alias possimus, illo mollitia quis, vitae, et architecto officia explicabo. Explicabo iusto, saepe voluptatibus sint unde eius itaque molestiae quisquam.
            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Voluptate cumque id pariatur repellat commodi velit dicta quaerat ullam vel natus. Corporis possimus alias, veritatis repellendus adipisci dolore amet quas quibusdam.
            Totam possimus voluptas labore! Impedit perferendis sapiente commodi rem numquam repudiandae voluptatibus quisquam laboriosam minus. Numquam consequuntur soluta libero, vitae adipisci, quisquam dolores ab a placeat distinctio fugiat accusamus ipsam!
            Necessitatibus in voluptate esse qui quod reprehenderit tempore incidunt ullam est veniam! Labore recusandae molestiae distinctio, ea error hic aspernatur delectus dignissimos ullam magni ratione, odit quia beatae amet qui!
            Earum beatae, voluptatum repellat adipisci facilis ea hic laboriosam pariatur cumque tempore vero dolor vitae, consequuntur voluptatibus ad! Illum, beatae. Aspernatur, sunt voluptatum in assumenda illum dignissimos consequuntur! Nostrum, quisquam?
            Voluptate excepturi est suscipit quos quam cum non deleniti nostrum alias possimus, illo mollitia quis, vitae, et architecto officia explicabo. Explicabo iusto, saepe voluptatibus sint unde eius itaque molestiae quisquam.
        </p>

    </div>

    <aside id="nav-container">

        <h3 id="tags-title">Tags</h3>

        <ul id="tag-list">

            <?php foreach ($currentPost['tags'] as $tag): ?>

                <li><a href="#"><?= $tag ?></a></li>

            <?php endforeach; ?>

        </ul>

        <h3 id="categories-title">Categorias</h3>
        <ul id="categories-list">

            <?php foreach ($categories as $category): ?>

                <li><a href="#"><?= $category ?></a></li>

            <?php endforeach; ?>

        </ul>

    </aside>

</main>



<?php
include_once('templates/footer.php');
?>