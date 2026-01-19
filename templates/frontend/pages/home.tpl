<div class="container">

    {foreach $categoriesWithArticles as $category}
        <div class="container-category">

            <div class="row">
                <div class="col">
                    <h2 class="m0">{$category.category.name}</h2>
                </div>
                <div class="col">
                    <p class="m0 text-right"><a href="/category/{$category.category.id}">View All</a></p>
                </div>
            </div>

            <div class="row row-left">
            
                {foreach $category.articles as $article}
                    <div class="col-3">
                        <p>{$article.image_path}</p>
                        <p>{$article.title}</p>
                    </div>
                {/foreach}

            </div>

        </div>
    {/foreach}

</div>