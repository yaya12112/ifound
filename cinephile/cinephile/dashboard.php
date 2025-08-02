<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard</title>
        
        <!-- CSS -->
        <link rel="stylesheet" href="css/bootstrap.css">
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <!-- Navbar -->
        <div class="navbar">
            <div class="nav-left">
                <a href="dashboard.php"><img src="img/logo.png" alt=""></a>
                <a href="movie_list_admin.php">Movies</a>
                <a href="movie_list_admin.php">Tv Shows</a>
                <a href="">People</a>
                <a href="">More</a>
            </div>
            <div class="nav-right">
                <a href="loginform.php">Logout</a>
            </div>
        </div>

        <div class="container pt-2 pb-3 mt-3 mb-3">
            <!-- Content -->
            <div class="section-content">
                <!-- Left -->
                <div class="section-left">
                    <div class="section-event">
                        <p class="section-sub-header">Event</p>
                        <div class="event">
                            <div class="row g-1">
                                <div class="col-4">
                                    <img src="img/news1.png" alt="">
                                    <p style="font-size: small; font-weight: 500">'How to Draw Anime & Manga: Premium' Course is Now Available!!</p>
                                </div>
                                <div class="col-4">
                                    <img src="img/news4.png" alt="">
                                    <p style="font-size: small; font-weight: 500">"My Next Life as a Vilainess: All Routes Lead to Doom!" Watch Party</p>
                                </div>
                                <div class="col-4">
                                    <img src="img/news3.png" alt="">
                                    <p style="font-size: small; font-weight: 500">MAL x Honeyfeed Web Novel Writing Contest</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Trending Movies -->
                    <div class="section-trending mt-2">
                        <p class="section-sub-header">Trending Movies</p>
                        <div class="trending">
                            <div class="row g-2">
                                <div class="col-2">
                                    <img src="img/m1.jpg" alt="">
                                </div>
                                <div class="col-2">
                                    <img src="img/m2.jpg" alt="">
                                </div>
                                <div class="col-2">
                                    <img src="img/m3.jpg" alt="">
                                </div>
                                <div class="col-2">
                                    <img src="img/m4.jpg" alt="">
                                </div>
                                <div class="col-2">
                                    <img src="img/m5.jpg" alt="">
                                </div>
                                <div class="col-2">
                                    <img src="img/m6.jpg" alt="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Trending TV Series -->
                    <div class="section-trending mt-4">
                        <p class="section-sub-header">Trending TV Series</p>
                        <div class="trending">
                            <div class="row g-2">
                                <div class="col-2">
                                    <img src="img/t1.jpg" alt="">
                                </div>
                                <div class="col-2">
                                    <img src="img/t2.jpg" alt="">
                                </div>
                                <div class="col-2">
                                    <img src="img/t3.jpg" alt="">
                                </div>
                                <div class="col-2">
                                    <img src="img/t4.jpg" alt="">
                                </div>
                                <div class="col-2">
                                    <img src="img/t5.jpg" alt="">
                                </div>
                                <div class="col-2">
                                    <img src="img/t6.jpg" alt="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upcoming Trailer -->
                    <div class="section-trending mt-4">
                        <p class="section-sub-header">Upcoming Movies Trailer</p>
                        <div class="trending">
                            <div class="row g-2">
                                <div class="col-4">
                                    <iframe width="100%" src="https://www.youtube.com/embed/JfVOs4VSpmA?si=Pof07ph8Lg0tLwC8" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                </div>
                                <div class="col-4">
                                    <iframe width="100%" src="https://www.youtube.com/embed/5fc8D25C6C4?si=bngND01t_jboFlSh" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                </div>
                                <div class="col-4">
                                    <iframe width="100%" src="https://www.youtube.com/embed/MG9uFX3uYq4?si=j2iqWweeNcThOANT" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- News -->
                    <div class="section-news mt-4">
                        <p class="section-sub-header">News</p>
                        <!-- Item 1 -->
                        <div class="news">
                            <div class="row">
                                <div class="col-1">
                                    <img src="img/n1.jpg" alt="">
                                </div>
                                <div class="col-11">
                                    <p class="news-header">James Gunn Responds To Rumors Of Superman Legacy Casting</p>
                                    <p class="news-content">Lorem ipsum dolor sit amet consectetur adipisicing elit. Blanditiis obcaecati voluptas repellendus, labore nobis ut. Ab eaque provident temporibus adipisci earum recusandae nisi fugiat reiciendis esse! Eum ad beatae nesciunt!</p>
                                </div>
                            </div>
                        </div>

                        <!-- Item 2 -->
                        <div class="news">
                            <div class="row mt-2">
                                <div class="col-1">
                                    <img src="img/n2.jpg" alt="">
                                </div>
                                <div class="col-11">
                                    <p class="news-header">New Karate Kid Movie Confirmed, Will Unite Original & 2010 Remake Stars</p>
                                    <p class="news-content">Lorem ipsum dolor sit amet consectetur adipisicing elit. Blanditiis obcaecati voluptas repellendus, labore nobis ut. Ab eaque provident temporibus adipisci earum recusandae nisi fugiat reiciendis esse! Eum ad beatae nesciunt!</p>
                                </div>
                            </div>
                        </div>

                        <!-- Item 3 -->
                        <div class="news">
                            <div class="row mt-2">
                                <div class="col-1">
                                    <img src="img/n3.jpg" alt="">
                                </div>
                                <div class="col-11">
                                    <p class="news-header">Why Frozen 3 & 4 Are Happening Back-To-Back Explained By Disney Exec</p>
                                    <p class="news-content">Lorem ipsum dolor sit amet consectetur adipisicing elit. Blanditiis obcaecati voluptas repellendus, labore nobis ut. Ab eaque provident temporibus adipisci earum recusandae nisi fugiat reiciendis esse! Eum ad beatae nesciunt!</p>
                                </div>
                            </div>
                        </div>

                        <!-- Item 4 -->
                        <div class="news">
                            <div class="row mt-2">
                                <div class="col-1">
                                    <img src="img/n4.jpg" alt="">
                                </div>
                                <div class="col-11">
                                    <p class="news-header">Ryan Gosling's Next Movie Has “Huge” Stunts That Haven't Been Done For Real In 10+ Years</p>
                                    <p class="news-content">Lorem ipsum dolor sit amet consectetur adipisicing elit. Blanditiis obcaecati voluptas repellendus, labore nobis ut. Ab eaque provident temporibus adipisci earum recusandae nisi fugiat reiciendis esse! Eum ad beatae nesciunt!</p>
                                </div>
                            </div>
                        </div>

                        <!-- Item 5 -->
                        <div class="news">
                            <div class="row mt-2">
                                <div class="col-1">
                                    <img src="img/n5.jpg" alt="">
                                </div>
                                <div class="col-11">
                                    <p class="news-header">Kingdom Of The Planet Of The Apes Director Clarifies Where It Fits Into The Franchise Timeline</p>
                                    <p class="news-content">Lorem ipsum dolor sit amet consectetur adipisicing elit. Blanditiis obcaecati voluptas repellendus, labore nobis ut. Ab eaque provident temporibus adipisci earum recusandae nisi fugiat reiciendis esse! Eum ad beatae nesciunt!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right -->
                <div class="section-right">
                    <!-- Top Movies -->
                    <div class="top-movies">
                        <table>
                            <!-- Table Header -->
                            <tr class="top-movies-header">
                                <td colspan="3">
                                    <p>Top Movies</p>
                                </td>
                                <td>
                                    <a href="">More</a>
                                </td>
                            </tr>

                            <!-- Item 1 -->
                            <tr class="row">
                                <td style="width: 1%;">
                                    <p>1</p>
                                </td>
                                <td style="width: 25%;">
                                    <img style="width: 100%;" src="img/m7.jpg" alt="">
                                </td>
                                <td style="width: 55%;">
                                    <a href="" class="trending-header mb-1">Interstellar</a>
                                    <p class="trending-items">Lorem ipsum dolor sit amet consectetur, adipisicing elit.</p>
                                </td>
                                <td style="width: 1%;">
                                    <a href="">add</a>
                                </td>
                            </tr>

                            <!-- Item 2 -->
                            <tr class="row">
                                <td style="width: 1%;">
                                    <p>2</p>
                                </td>
                                <td style="width: 25%;">
                                    <img style="width: 100%;" src="img/m8.jpg" alt="">
                                </td>
                                <td style="width: 55%;">
                                    <a href="" class="trending-header mb-1">Tenki no Ko</a>
                                    <p class="trending-items">Lorem ipsum dolor sit amet consectetur, adipisicing elit.</p>
                                </td>
                                <td style="width: 1%;">
                                    <a href="">add</a>
                                </td>
                            </tr>

                            <!-- Item 3 -->
                            <tr class="row">
                                <td style="width: 1%;">
                                    <p>3</p>
                                </td>
                                <td style="width: 25%;">
                                    <img style="width: 100%;" src="img/m9.jpg" alt="">
                                </td>
                                <td style="width: 55%;">
                                    <a href="film/oppenheimer.html" class="trending-header mb-1">Oppenheimer</a>
                                    <p class="trending-items">Lorem ipsum dolor sit amet consectetur, adipisicing elit.</p>
                                </td>
                                <td style="width: 1%;">
                                    <a href="">add</a>
                                </td>
                            </tr>
                            
                        </table>
                    </div>

                    <!-- Top TV Series -->
                    <div class="top-upcoming-movies mt-3">
                        <table>
                            <!-- Table Header -->
                            <tr class="top-upcoming-movies-header">
                                <td colspan="3">
                                    <p>Top TV Series</p>
                                </td>
                                <td>
                                    <a href="">More</a>
                                </td>
                            </tr>

                            <!-- Item 1 -->
                            <tr class="row">
                                <td style="width: 1%;">
                                    <p>1</p>
                                </td>
                                <td style="width: 25%;">
                                    <img style="width: 100%;" src="img/t10.jpg" alt="">
                                </td>
                                <td style="width: 55%;">
                                    <p class="trending-header mb-1">Wednesday</p>
                                    <p class="trending-items">Lorem ipsum dolor sit amet consectetur, adipisicing elit.</p>
                                </td>
                                <td style="width: 1%;">
                                    <a href="">add</a>
                                </td>
                            </tr>

                            <!-- Item 2 -->
                            <tr class="row">
                                <td style="width: 1%;">
                                    <p>2</p>
                                </td>
                                <td style="width: 25%;">
                                    <img style="width: 100%;" src="img/t9.jpg" alt="">
                                </td>
                                <td style="width: 55%;">
                                    <p class="trending-header mb-1">Family Guys</p>
                                    <p class="trending-items">Lorem ipsum dolor sit amet consectetur, adipisicing elit.</p>
                                </td>
                                <td style="width: 1%;">
                                    <a href="">add</a>
                                </td>
                            </tr>

                            <!-- Item 3 -->
                            <tr class="row">
                                <td style="width: 1%;">
                                    <p>3</p>
                                </td>
                                <td style="width: 25%;">
                                    <img style="width: 100%;" src="img/t7.jpg" alt="">
                                </td>
                                <td style="width: 55%;">
                                    <p class="trending-header mb-1">Jujutsu Kaisen</p>
                                    <p class="trending-items">Lorem ipsum dolor sit amet consectetur, adipisicing elit.</p>
                                </td>
                                <td style="width: 1%;">
                                    <a href="">add</a>
                                </td>
                            </tr>
                            
                        </table>
                    </div>

                    <!-- Top Upcoming Movies -->
                    <div class="top-upcoming-movies mt-3">
                        <table>
                            <!-- Table Header -->
                            <tr class="top-upcoming-movies-header">
                                <td colspan="3">
                                    <p>Top Upcoming Movies</p>
                                </td>
                                <td>
                                    <a href="">More</a>
                                </td>
                            </tr>

                            <!-- Item 1 -->
                            <tr class="row">
                                <td style="width: 1%;">
                                    <p>1</p>
                                </td>
                                <td style="width: 25%;">
                                    <img style="width: 100%;" src="img/um1.jpg" alt="">
                                </td>
                                <td style="width: 55%;">
                                    <p class="trending-header mb-1">Napoleon</p>
                                    <p class="trending-items">Lorem ipsum dolor sit amet consectetur, adipisicing elit.</p>
                                </td>
                                <td style="width: 1%;">
                                    <a href="">add</a>
                                </td>
                            </tr>

                            <!-- Item 2 -->
                            <tr class="row">
                                <td style="width: 1%;">
                                    <p>2</p>
                                </td>
                                <td style="width: 25%;">
                                    <img style="width: 100%;" src="img/um2.jpg" alt="">
                                </td>
                                <td style="width: 55%;">
                                    <p class="trending-header mb-1">Seishun Buta Yarou</p>
                                    <p class="trending-items">Lorem ipsum dolor sit amet consectetur, adipisicing elit.</p>
                                </td>
                                <td style="width: 1%;">
                                    <a href="">add</a>
                                </td>
                            </tr>

                            <!-- Item 3 -->
                            <tr class="row">
                                <td style="width: 1%;">
                                    <p>3</p>
                                </td>
                                <td style="width: 25%;">
                                    <img style="width: 100%;" src="img/um3.jpg" alt="">
                                </td>
                                <td style="width: 55%;">
                                    <p class="trending-header mb-1">Trolls Band Together</p>
                                    <p class="trending-items">Lorem ipsum dolor sit amet consectetur, adipisicing elit.</p>
                                </td>
                                <td style="width: 1%;">
                                    <a href="">add</a>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- Top Upcoming TV Series -->
                    <div class="top-upcoming-movies mt-3">
                        <table>
                            <!-- Table Header -->
                            <tr class="top-upcoming-movies-header">
                                <td colspan="3">
                                    <p>Top Upcoming TV Series</p>
                                </td>
                                <td>
                                    <a href="">More</a>
                                </td>
                            </tr>

                            <!-- Item 1 -->
                            <tr class="row">
                                <td style="width: 1%;">
                                    <p>1</p>
                                </td>
                                <td style="width: 25%;">
                                    <img style="width: 100%;" src="img/ut1.jpg" alt="">
                                </td>
                                <td style="width: 55%;">
                                    <p class="trending-header mb-1">The Lazarus Project</p>
                                    <p class="trending-items">Lorem ipsum dolor sit amet consectetur, adipisicing elit.</p>
                                </td>
                                <td style="width: 1%;">
                                    <a href="">add</a>
                                </td>
                            </tr>

                            <!-- Item 2 -->
                            <tr class="row">
                                <td style="width: 1%;">
                                    <p>2</p>
                                </td>
                                <td style="width: 25%;">
                                    <img style="width: 100%;" src="img/ut3.jpg" alt="">
                                </td>
                                <td style="width: 55%;">
                                    <a href="film/frieren.html" class="trending-header mb-1">Sousou no Frieren</a>
                                    <p class="trending-items">Lorem ipsum dolor sit amet consectetur, adipisicing elit.</p>
                                </td>
                                <td style="width: 1%;">
                                    <a href="">add</a>
                                </td>
                            </tr>

                            <!-- Item 3 -->
                            <tr class="row">
                                <td style="width: 1%;">
                                    <p>3</p>
                                </td>
                                <td style="width: 25%;">
                                    <img style="width: 100%;" src="img/ut2.webp" alt="">
                                </td>
                                <td style="width: 55%;">
                                    <p class="trending-header mb-1">Hibike! Euphonium</p>
                                    <p class="trending-items">Lorem ipsum dolor sit amet consectetur, adipisicing elit.</p>
                                </td>
                                <td style="width: 1%;">
                                    <a href="">add</a>
                                </td>
                            </tr>
                            
                        </table>
                    </div>

                </div>

                    
            </div>
            <p>&ensp;&ensp;&ensp;&ensp;<br>&ensp;&ensp;&ensp;&ensp;<br>&ensp;&ensp;&ensp;&ensp;<br>&ensp;&ensp;&ensp;&ensp;<br>&ensp;&ensp;&ensp;&ensp;<br>&ensp;&ensp;&ensp;&ensp;<br></p>
        </div>

        <!-- Footer -->
        <div class="footer">
            
        </div>
    </body>
</html>