<!-- ========== Left Sidebar Start ========== -->


<div class="left side-menu">
    <div class="sidebar-inner slimscrollleft">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <ul>

                <li class="has_sub">
                    <a href="<?= base_url("admin") ?>" class="waves-effect">
                        <i class="zmdi zmdi-view-dashboard"></i><span> Dashboard  </span> </a>
                </li>

                <li class="has_sub" style="display: <?= ($user->Type==999 ) ?'none':'' ?>" >
                    <a href="javascript:void(0);" class="waves-effect">
                        <i class="ion-gear-a"></i>
                        <span>Pre-Setting </span>
                        <span class="menu-arrow">
                        </span>
                    </a>
                    <ul >

                        <li class="has_sub" >
                            <a href="javascript:" class="waves-effect">
                                <i class="ion ion-ios7-world"></i>
                                <span> Language </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/Language/create') ?>"><span>Create</span></a></li>
                                <li><a href="<?= base_url('admin/Language') ?>"><span>Manage</span></a></li>
                            </ul>
                        </li>

                        <li class="has_sub" >
                            <a href="javascript:" class="waves-effect">
                                <i class="ion ion-flag"></i>
                                <span> Country </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/country/create') ?>"><span>Create</span></a></li>
                                <li><a href="<?= base_url('admin/country') ?>"><span>Manage</span></a></li>
                            </ul>
                        </li>

                        <li class="has_sub" >
                            <a href="javascript:" class="waves-effect">
                                <i class="ion ion-android-folder"></i>
                                <span> Vessel Type </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/Vessel/create') ?>"><span>Create</span></a></li>
                                <li><a href="<?= base_url('admin/Vessel') ?>"><span>Manage</span></a></li>
                            </ul>
                        </li>





                    </ul>
                </li>
            <li class="has_sub" style="display: <?= ($user->Type==999 ) ?'none':'' ?>">
                    <a href="javascript:void(0);" class="waves-effect">
                        <i class="ion-settings"></i>
                        <span>Master Setting </span>
                        <span class="menu-arrow">
                        </span>
                    </a>
                    <ul >

                        <li class="has_sub" style="display:none;" >
                            <a href="#" class="waves-effect">
                                <i class="zmdi zmdi-folder"></i>
                                <span> Banner Manager </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/banner/create') ?>"><span>Create</span></a></li>
                                <li><a href="<?= base_url('admin/banner/') ?>"><span>Manage</span></a></li>
                            </ul>
                        </li>


                        <li class="has_sub" style="display: none">
                            <a href="#" class="waves-effect">
                                <i class="ion ion-at"></i>
                                <span> Brand </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/brand/create') ?>"><span>Create</span></a></li>
                                <li><a href="<?= base_url('admin/brand/') ?>"><span>Manage</span></a></li>
                                <li><a href="<?= base_url('admin/brand/rearrange') ?>"><span>Category Re-arrange</span></a></li>
                            </ul>
                        </li>

                        <li class="has_sub" style="">
                            <a href="#" class="waves-effect">
                                <i class="ion ion-android-book"></i>
                                <span>Job Category </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/category/create') ?>"><span>Create</span></a></li>
                                <li><a href="<?= base_url('admin/category/') ?>"><span>Manage</span></a></li>
                            </ul>
                        </li>

                        <li class="has_sub">
                            <a href="#" class="waves-effect">
                                <i class="ion ion-clipboard"></i>
                                <span> Doc: Category </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/DocumentCategory/create') ?>"><span>Create</span></a></li>
                                <li><a href="<?= base_url('admin/DocumentCategory/') ?>"><span>Manage</span></a></li>
                            </ul>
                        </li>

                        <li class="has_sub" >
                            <a href="#" class="waves-effect">
                                <i class="zmdi zmdi-delicious"></i>
                                <span> Rank Category </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/RankCategory/create') ?>"><span>Create</span></a></li>
                                <li><a href="<?= base_url('admin/RankCategory') ?>"><span>Manage</span></a></li>
                                <li><a href="<?= base_url('admin/RankCategory/rearrange') ?>"><span>Re-arrange</span></a></li>
                            </ul>
                        </li>
                        <li class="has_sub"  >
                            <a href="javascript:" class="waves-effect">
                                <i class="zmdi zmdi-fire"></i>
                                <span> Foreign Principal </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/foreign/create') ?>"><span>Create</span></a></li>
                                <li><a href="<?= base_url('admin/foreign/') ?>"><span>Manage</span></a></li>
                            </ul>
                        </li>

                    </ul>
                </li>

                <li class="has_sub" style="display: <?= ($user->Type==999 ) ?'none':'' ?>" >
                    <a href="javascript:" class="waves-effect">
                        <i class="fa fa-anchor"></i>
                        <span> Vacancy </span> <span
                            class="menu-arrow"></span> </a>
                    <ul style="">
                        <li><a href="<?= base_url('admin/Vacancy/create') ?>"><span>Create</span></a></li>
                        <li><a href="<?= base_url('admin/Vacancy') ?>"><span>Manage</span></a></li>
                    </ul>
                </li>


                <li class="has_sub" style="display: <?= ($user->Type==999 ) ?'none':'' ?>">
                    <a href="#" class="waves-effect">
                        <i class="fa fa-anchor"></i>
                        <span> Applications </span> <span
                            class="menu-arrow"></span> </a>
                    <ul style="">
                        <li style="display:none;"><a href="<?= base_url('admin/applications/create') ?>"><span>Create</span></a></li>
                        <li><a href="<?= base_url('admin/applications') ?>"><span>Manage</span></a></li>
                        <li><a href="<?= base_url('admin/applications/download_resumes') ?>"><span>Download Resumes</span></a></li>
                        <li style="display:none;"><a href="<?= base_url('admin/applications/expired') ?>"><span>Expired Documents App:</span></a></li>
                    </ul>
                </li>

                <li class="has_sub" style="display: <?= ($user->Type==999 ) ?'none':'' ?>">
                    <a href="#" class="waves-effect">
                        <i class="ion ion-android-book"></i>
                        <span> User Privilage  </span> <span
                            class="menu-arrow"></span> </a>
                    <ul style="">
                        <li><a href="<?= base_url('admin/setting/create') ?>"><span>Users Create</span></a></li>
                        <li><a href="<?= base_url('admin/setting/setting_index') ?>"><span>Users List</span></a></li>

                    </ul>
                </li>




            <li class="has_sub"  style="display: none">
                    <a href="#" class="waves-effect">
                        <i class="zmdi zmdi-star-circle"></i>
                        <span> Coupon </span> <span
                            class="menu-arrow"></span> </a>
                    <ul style="">
                        <li><a href="<?= base_url('admin/coupon/create') ?>"><span>Create</span></a></li>
                        <li><a href="<?= base_url('admin/coupon/') ?>"><span>Manage</span></a></li>
                    </ul>
                </li>


                <li class="has_sub" style="display: none">
                    <a href="#" class="waves-effect">
                        <i class="fa fa-cart-plus"></i>
                        <span> Product </span> <span
                            class="menu-arrow"></span> </a>
                    <ul style="">
                        <li><a href="<?= base_url('admin/product/create') ?>"><span>Create</span></a></li>
                        <li><a href="<?= base_url('admin/product/') ?>"><span>Manage</span></a></li>
                        <li><a href="<?= base_url('admin/product/rearrange') ?>"><span>Home Page Products</span></a>
                        </li>
                    </ul>
                </li>

            <li class="has_sub"  style="display: none">
                <a href="#" class="waves-effect">
                    <i class="fa fa-anchor"></i>
                    <span> Products  Re-arrange</span> <span
                        class="menu-arrow"></span> </a>
                <ul style="">
                    <li><a href="<?= base_url('admin/product/categoryRearrange') ?>"><span>Category Products</span></a></li>
                </ul>
            </li>
                <li class="has_sub">
                    <a href="#" class="waves-effect">
                        <i class="fa fa-anchor"></i>
                        <span>Assign Applications  </span> <span
                            class="menu-arrow"></span> </a>
                    <ul style="">
                        <!--<li style="display: <?= ($user->Type==999 ) ?'none':'' ?>"><a href="<?= base_url('admin/AssignApplications') ?>"><span>Manage</span></a></li>-->
                        <!--<li style="display: <?= ($user->Type!=999 ) ?'none':'' ?>"><a href="<?= base_url('admin/AssignApplications/view_applications') ?>"><span>View</span></a></li>-->
                        <!--<li style="display: <?= ($user->Type!=999 ) ?'none':'' ?>"><a href="<?= base_url('admin/Communication/view_foreign_app') ?>"><span>Communication</span></a></li>-->
                        <!--<li style="display: <?= ($user->Type==999 ) ?'none':'' ?>"><a href="<?= base_url('admin/Communication/view_foreign_users') ?>"><span>Communication</span></a></li>-->
                        <!--<li style="display: <?= ($user->Type==999 ) ?'none':'' ?>"><a href="<?= base_url('admin/Communication/view_users') ?>"><span>Communication With User</span></a></li>-->
                        <li style="display: <?= ($user->Type==999 ) ?'none':'' ?>"><a href="#"><span>Manage</span></a></li>
                        <li style="display: <?= ($user->Type!=999 ) ?'none':'' ?>"><a href="#"><span>View</span></a></li>
                        <li style="display: <?= ($user->Type!=999 ) ?'none':'' ?>"><a href="#"><span>Communication</span></a></li>
                        <li style="display: <?= ($user->Type==999 ) ?'none':'' ?>"><a href="#"><span>Communication</span></a></li>
                        <li style="display: <?= ($user->Type==999 ) ?'none':'' ?>"><a href="#"><span>Communication With User</span></a></li>
                    </ul>
                </li>




            <li class="has_sub"  style="display: none">
                <a href="javascript:void(0);" class="waves-effect">
                    <i class="fa fa-home"></i>
                    <span>Home Page Manage </span>
                        <span class="menu-arrow">
                        </span>
                </a>
                <ul >
                        <li class="has_sub" style="display: none">
                            <a href="#" class="waves-effect">
                                <i class="fa fa-anchor"></i>
                                <span>Best Sellers  </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/BestSellers/') ?>"><span>Manage</span></a></li>
                            </ul>
                        </li>
                        <li class="has_sub" style="display: none">
                            <a href="#" class="waves-effect">
                                <i class="fa fa-anchor"></i>
                                <span>Trending Product  </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/TrendingProduct/') ?>"><span>Manage</span></a></li>
                            </ul>
                        </li>
                        <li class="has_sub" style="display: none">
                            <a href="#" class="waves-effect">
                                <i class="fa fa-anchor"></i>
                                <span>On Sale  </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/OnSale/') ?>"><span>Manage</span></a></li>
                            </ul>
                        </li>
                        <li class="has_sub" style="display: none">
                            <a href="#" class="waves-effect">
                                <i class="fa fa-anchor"></i>
                                <span>Top Sellers  </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/TopSellers/') ?>"><span>Manage</span></a></li>
                        </ul>
                        </li>
                        <li class="has_sub" style="display: none">
                            <a href="#" class="waves-effect">
                                <i class="fa fa-anchor"></i>
                                <span>Special Product  </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/SpecialProduct/') ?>"><span>Manage</span></a></li>
                        </ul>
                        </li>
                    <li class="has_sub" style="display: none">
                        <a href="#" class="waves-effect">
                            <i class="fa fa-anchor"></i>
                            <span>Special Offer Slider  </span> <span
                                class="menu-arrow"></span> </a>
                        <ul style="">
                            <li><a href="<?= base_url('admin/SpecialOfferSlider/create') ?>"><span>Create</span></a></li>
                            <li><a href="<?= base_url('admin/SpecialOfferSlider/') ?>"><span>Manage</span></a></li>
                            <li><a href="<?= base_url('admin/SpecialOfferSlider/rearrange') ?>"><span>Slider Re-arrange</span></a></li>
                        </ul>
                    </li>
                        <li class="has_sub" >
                            <a href="#" class="waves-effect">
                                <i class="fa fa-anchor"></i>
                                <span> New Arrivals  </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/NewArrivals/') ?>"><span>Manage</span></a></li>
                            </ul>
                        </li>
                        <li class="has_sub" style="display: none">
                            <a href="#" class="waves-effect">
                                <i class="fa fa-anchor"></i>
                                <span>Home category  </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/HomePageCategory/') ?>"><span>Manage</span></a></li>
                            </ul>
                        </li>
                        <li class="has_sub" style="display: none">
                            <a href="#" class="waves-effect">
                                <i class="ion ion-stats-bars  "></i>
                                <span> Advertisement </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/advertisement/') ?>"><span>Manage</span></a></li>
                            </ul>
                        </li>
                        <li class="has_sub" style="display: none">
                            <a href="#" class="waves-effect">
                                <i class=" ion-images "></i>
                                <span> Slider </span> <span
                                    class="menu-arrow"></span> </a>
                            <ul style="">
                                <li><a href="<?= base_url('admin/slider/create') ?>"><span>Create</span></a></li>
                                <li><a href="<?= base_url('admin/slider/') ?>"><span>Manage</span></a></li>
                                <li><a href="<?= base_url('admin/slider/rearrange') ?>"><span>Slider Re-arrange</span></a></li>
                            </ul>
                        </li>
                </ul>

            </li>






                <li class="has_sub" style="display: none" >
                    <a href="#" class="waves-effect">
                        <i class="ion ion-android-wifi"></i>
                        <span> Project </span> <span
                            class="menu-arrow"></span> </a>
                    <ul style="">
                        <li><a href="<?= base_url('admin/Project/create') ?>"><span>Create</span></a></li>
                        <li><a href="<?= base_url('admin/Project/') ?>"><span>Manage</span></a></li>
                        <li><a href="<?= base_url('admin/Project/rearrange') ?>"><span>Blog Re-arrange</span></a></li>
                    </ul>
                </li>

                <li class="has_sub" style="display: none">
                    <a href="#" class="waves-effect">
                        <i class="ion ion-bag"></i>
                        <span> Blog </span> <span
                            class="menu-arrow"></span> </a>
                    <ul style="">
                        <li><a href="<?= base_url('admin/blog/create') ?>"><span>Create</span></a></li>
                        <li><a href="<?= base_url('admin/blog/') ?>"><span>Manage</span></a></li>
                        <li><a href="<?= base_url('admin/blog/rearrange') ?>"><span>Blog Re-arrange</span></a></li>
                    </ul>
                </li>
                <li class="has_sub" style="display: none">
                    <a href="#" class="waves-effect">
                        <i class="ion ion-android-book"></i>
                        <span> News & Events </span> <span
                            class="menu-arrow"></span> </a>
                    <ul style="">
                        <li><a href="<?= base_url('admin/Events/create') ?>"><span>Create</span></a></li>
                        <li><a href="<?= base_url('admin/Events/') ?>"><span>Manage</span></a></li>
                        <li><a href="<?= base_url('admin/Events/rearrange') ?>"><span>Events Re-arrange</span></a>
                        </li>
                    </ul>
                </li>

            <li class="has_sub"  style="display: none">
                <a href="#" class="waves-effect">
                    <i class="ion ion-at"></i>
                    <span> Testimonials  </span> <span
                        class="menu-arrow"></span> </a>
                <ul style="">
                    <li><a href="<?= base_url('admin/Testimonials/create') ?>"><span>Create</span></a></li>
                    <li><a href="<?= base_url('admin/Testimonials/') ?>"><span>Manage</span></a></li>
                    <li><a href="<?= base_url('admin/Testimonials/rearrange') ?>"><span>Testimonials Re-arrange</span></a>
                    </li>
                </ul>
            </li>
                <li class="has_sub" style="display: none">
                    <a href="#" class="waves-effect">
                        <i class=" ion-information "></i>
                        <span> Reports  </span> <span
                            class="menu-arrow"></span> </a>
                    <ul style="">
                        <li><a href="<?= base_url('admin/Reports/news_letter_email') ?>"><span>News Letter eMail</span></a></li>
                    </ul>
                </li>


            </ul>
            <div class="clearfix"></div>
        </div>
        <!--- Sidemenu -->
        <!-- Sidebar -->
        <div class="clearfix"></div>

    </div>

</div>
<!-- Left Sidebar End -->