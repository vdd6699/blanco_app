<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8">
    <title>Blanco Floral</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
    <link rel="stylesheet" href="{{ asset('css/prosper-florist-flower-delivery.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Axios CDN -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>

<body>
    <header class="header">
        @include('components.header')
    </header>
    <!-- ...existing code... -->
    <main class="main-hero">
        <div class="menu-section">
            <div class="menu-title-row itemListings-subheader col-xs-12 col-sm-12 col-md-12">
                <h3 class=" itemListings-subheader col-xs-12 col-sm-12 col-md-12">Browse Designs
                    <div class="clearfix d-block d-sm-none"></div>
                    <a class="itemListings-subheaderLink" href="/prosper-florist-flower-delivery/">
                        See all flowers <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </h3>
            </div>
            <div class="menu-bar">
                <div class="search_bar col-xs-12 col-sm-3 col-md-3">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <form class="menu-search">
                            <div class="form-input">
                                <i class="fa fa-search search-icon" aria-hidden="true"></i>
                                <input type="text" placeholder="Search Catalog" class="search-input" />
                            </div>
                            <button type="submit" class="search-btn">Go</button>
                        </form>
                    </div>
                </div>
                <div class="bar-quick_select col-xs-12 col-sm-9 col-md-9 hidden-xs">
                    <div>
                        <span class="bar-helper_text">BROWSE BY:</span>
                        <ul id="flower-filter-all" class="bar-flower_select">
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <section class="product-list">
            <div class="product-flex-row" style="display:flex; gap:24px;">
                <div class="aside-3" style="flex:3; background:#f8f8f8; min-height:100px; border-radius:8px;">
                    <div id="flower-filter-options" class="filter-group">
                        <div class="filter-section">
                            <div class="filter-title">Price</div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>$49.99 or less</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>$50 - $74.99</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>$75 - $99.99</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>$100 - $124.99</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>$125 - $149.99</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>$150 and above</span></label></div>
                        </div>
                        <div class="filter-section">
                            <div class="filter-title">Availability</div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>In Stock</span></label></div>
                        </div>
                        <div class="filter-section">
                            <div class="filter-title">Order Online</div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Bouquet</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Boxes</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Vase</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Bridal Bouquet Collection</span></label></div>
                        </div>
                        <div class="filter-section">
                            <div class="filter-title">Occasions</div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Anniversary</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Autumn</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Birthday</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Congrats</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Get Well</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Gift Sets</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Grandparent's Day</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Halloween</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>I'm Sorry</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Just Because</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Labor Day</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Love and Romance</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>New Baby</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Parent's Day</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Quinceañera</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Rosh Hashanah</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Summer</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Sympathy and Funeral</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Thank You</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Wedding</span></label></div>
                        </div>
                        <div class="filter-section">
                            <div class="filter-title">Flower Type</div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Dahlias</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Delphinium</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Daisies</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Hyacinth</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Hydrangeas</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Iris</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Succulents</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Lilac</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Lilies</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Calla Lilies</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Cymbidium Orchid</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Ranunculus</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Roses</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Stock</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Sunflowers</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Tropical</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Tulips</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Bells of Ireland</span></label></div>
                        </div>
                        <div class="filter-section">
                            <div class="filter-title">Color</div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Red</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Pink</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Purple</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>White</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Yellow</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Lavender</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Peach</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Green</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Blue</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Orange</span></label></div>
                        </div>
                        <div class="filter-section">
                            <div class="filter-title">Style</div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Traditional</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Modern</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Grand</span></label></div>
                        </div>
                        <div class="filter-section">
                            <div class="filter-title">Sympathy Type</div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Bouquet</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Casket</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Easels</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>For the Home</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>For the Service</span></label></div>
                            <div class="filter-checkbox-row"><label><input type="checkbox"
                                        class="filter-checkbox" /><span>Vase</span></label></div>
                        </div>
                    </div>
                </div>
                <div class="main-9" style="flex:9;">
                    <div class="products-header-row">
                        <div class="products-title">Shop All</div>
                        <div class="products-sort">
                            <label for="sort-feature">Sort by</label>
                            <select id="sort-feature">
                                <option value="default">Featured</option>
                                <option value="price-asc">Price: Low to High</option>
                                <option value="price-desc">Price: High to Low</option>
                                <option value="name-asc">Name: A-Z</option>
                                <option value="name-desc">Name: Z-A</option>
                            </select>
                        </div>
                    </div>
                    <div class="products-pagination-row"
                        style="display:flex; align-items:center; justify-content:space-between; margin-bottom:18px;">
                        <div class="products-desc" style="font-size:15px; color:#444;">Items 1-48 of 96</div>
                        <div class="products-pagination">
                            <nav class="pagination-nav" style="display:flex;">
                                <a href="#"
                                    style="padding:4px 10px; border:1px solid #ccc; color:#333; text-decoration:none;">&laquo;</a>
                                <a href="#" class="pagination-btn current">1</a>
                                <a href="#" class="pagination-btn">2</a>
                                <a href="#" class="pagination-btn">3</a>
                                <a href="#" class="pagination-btn">4</a>
                                <a href="#"
                                    style="padding:4px 10px; border:1px solid #ccc; color:#333; text-decoration:none;">&raquo;</a>
                            </nav>
                        </div>
                    </div>
                    <div class="products-grid">
                        <!-- <div class="product-item">
                            <img src="{{ asset('assets/flower.avif') }}" alt="Product 1">
                            <div class="product-detail">
                                <div class="product-name">Bouquet 1</div>
                                <div class="product-price">$39.99</div>
                                <span class="product-btn"><i class="fa fa-truck"
                                        style="margin-right:8px;transform:scaleX(-1);"></i> NEXT-DAY DELIVERY</span>
                            </div>
                        </div>

                        <div class="product-item">
                            <img src="{{ asset('assets/flower.avif') }}" alt="Product 2">
                            <div class="product-detail">
                                <div class="product-name">Bouquet 1</div>
                                <div class="product-price">$39.99</div>
                                <span class="product-btn"><i class="fa fa-truck"
                                        style="margin-right:8px;transform:scaleX(-1);"></i> NEXT-DAY DELIVERY</span>
                            </div>
                        </div>
                        <div class="product-item">
                            <img src="{{ asset('assets/flower.avif') }}" alt="Product 3">
                            <div class="product-detail">
                                <div class="product-name">Bouquet 3</div>
                                <div class="product-price">$29.99</div>
                                <span class="product-btn"><i class="fa fa-truck"
                                        style="margin-right:8px;transform:scaleX(-1);"></i> NEXT-DAY DELIVERY</span>
                            </div>
                        </div>
                        <div class="product-item">
                            <img src="{{ asset('assets/flower.avif') }}" alt="Product 4">
                            <div class="product-detail">
                                <div class="product-name">Bouquet 4</div>
                                <div class="product-price">$49.99</div>
                                <span class="product-btn"><i class="fa fa-truck"
                                        style="margin-right:8px;transform:scaleX(-1);"></i> NEXT-DAY DELIVERY</span>
                            </div>
                        </div> -->
                        @foreach ($lstProducts as $product)
                        <div class="product-item">
                            <img src="{{ $product->product_image_url }}" alt="Product 1">
                            <div class="product-detail">
                                <div class="product-price">${{ $product->standard_price }}</div>
                                <div class="product-name">{{ $product->product_name }}</div>
                                <span class="product-btn"><i class="fa fa-truck"
                                        style="margin-right:8px;transform:scaleX(-1);"></i> NEXT-DAY DELIVERY</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="products-header-row">
                        <div class="products-title"></div>
                        <div class="products-sort">
                            <label for="sort-feature">Sort by</label>
                            <select id="sort-feature">
                                <option value="default">Featured</option>
                                <option value="price-asc">Price: Low to High</option>
                                <option value="price-desc">Price: High to Low</option>
                                <option value="name-asc">Name: A-Z</option>
                                <option value="name-desc">Name: Z-A</option>
                            </select>
                        </div>
                    </div>
                    <div class="products-pagination-row"
                        style="display:flex; align-items:center; justify-content:space-between; margin-bottom:18px;">
                        <div class="products-desc" style="font-size:15px; color:#444;">Items 1-48 of 96</div>
                        <div class="products-pagination">
                            <nav class="pagination-nav" style="display:flex;">
                                <a href="#"
                                    style="padding:4px 10px; border:1px solid #ccc; color:#333; text-decoration:none;">&laquo;</a>
                                <a href="#" class="pagination-btn current">1</a>
                                <a href="#" class="pagination-btn">2</a>
                                <a href="#" class="pagination-btn">3</a>
                                <a href="#" class="pagination-btn">4</a>
                                <a href="#"
                                    style="padding:4px 10px; border:1px solid #ccc; color:#333; text-decoration:none;">&raquo;</a>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <section id="super-footer">
        @include('components.footer-detail')
    </section>
</body>

</html>
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/productApi.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', async function () {
        await fetchOptions("https://blancofloral.shop/api/home");
        renderFlowerFilters(window.productOptions.lstShoppingOptionFilters || [], "flower-filter-all");
    });
</script>