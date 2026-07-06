<?php if (!isset($path)) $path="assets2/";?>
<style>

    .slide-img1,.slide-img2,.slide-img3{
        height: 400px;
    }

    .slide-img1 {
        background-image: url('<?=assets($path."img/img0.png")?>');
        background-size: 100%;
        background-repeat: no-repeat;
    }

    .slide-img2 {
        background-image: url('<?=$path?>img/img1.jpg');
        background-size: cover;
        background-repeat: no-repeat;
    }

    .slide-img3 {
        background-image: url('<?=$path?>img/img2.jpg');
        background-size: cover;
        background-repeat: no-repeat;
    }
.carousel-control-prev,.carousel-control-next{
    top: 50%;
}
</style>

<div class="col-md-12 col-sm-12">
    <div class="card">

        <div class="card-content">
            <div class="card-body">
                <div id="carousel-example-caption" class="carousel slide" data-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-target="#carousel-example-caption" data-slide-to="0" class="active"></li>
                        <li data-target="#carousel-example-caption" data-slide-to="1"></li>
                        <li data-target="#carousel-example-caption" data-slide-to="2"></li>
                    </ol>
                    <div class="carousel-inner" role="listbox" >
                        <div class="carousel-item active">
                            <div  class="slide-img1 w-100" ></div>
                            <div class="carousel-caption">

                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="slide-img2 w-100" ></div>
                            <div class="carousel-caption">

                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="slide-img3 w-100" ></div>
                            <div class="carousel-caption">
                            </div>
                        </div>
                    </div>
                    <a class="carousel-control-prev" href="#carousel-example-caption" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next text-right" href="#carousel-example-caption" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>