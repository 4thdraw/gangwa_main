<section id="designGallery" class='py-5 overflow-x-hidden vw-100'>
	<div class="max-width mx-auto py-4">
		<h2 class='fw400 fs-33 line-height-1 mb-4 d-flex gap-2 align-items-center letter-spacing-0-5'>
			<strong class='active-color fs-37 fw700 '>
				시공갤러리
			</strong>
			20년 시공노하우 완성한 공간들
		</h2>
		<div class="swiper overflow-visible">
			<div class="swiper-wrapper">
				<div class="swiper-slide">
					<div class="imgThumb">
						<a href=""><img src="<?php echo $kw_url.'/img/2025/product/gallery0.jpg'; ?>" alt=""></a>
						<a href="" class='d-flex flex-column  align-items-center gap-2 my-3 line-height-1'>
							<span class='fs-20 fw500 pb-1 gray-text'>현관매트</span>
							<span class='fs-16 fw600  pb-1 active-color'>로고매트, 브러쉬 조립매트</span>
							<span class='fs-16 fw600'>서울삼각산초등학교 각 출입구</span>
						</a>
					</div>
				</div>
				<div class="swiper-slide">
					<div class="imgThumb">
						<a href=""><img src="<?php echo $kw_url.'/img/2025/product/gallery1.jpg'; ?>" alt=""></a>
						<a href="" class='d-flex flex-column  align-items-center gap-2 my-3 line-height-1'>
							<span class='fs-20 fw500 pb-1 gray-text'>현관매트</span>
							<span class='fs-16 fw600  pb-1 active-color'>로고매트, 브러쉬 조립매트</span>
							<span class='fs-16 fw600'>서울삼각산초등학교 각 출입구</span>
						</a>
					</div>
				</div>
				<div class="swiper-slide">
					<div class="imgThumb">
						<a href=""><img src="<?php echo $kw_url.'/img/2025/product/gallery2.jpg'; ?>" alt=""></a>
						<a href="" class='d-flex flex-column  align-items-center gap-2 my-3 line-height-1'>
							<span class='fs-20 fw500 pb-1 gray-text'>현관매트</span>
							<span class='fs-16 fw600  pb-1 active-color'>로고매트, 브러쉬 조립매트</span>
							<span class='fs-16 fw600'>서울삼각산초등학교 각 출입구</span>
						</a>
					</div>
				</div>
				<div class="swiper-slide">
					<div class="imgThumb">
						<a href=""><img src="<?php echo $kw_url.'/img/2025/product/gallery3.jpg'; ?>" alt=""></a>
						<a href="" class='d-flex flex-column  align-items-center gap-2 my-3 line-height-1'>
							<span class='fs-20 fw500 pb-1 gray-text'>현관매트</span>
							<span class='fs-16 fw600  pb-1 active-color'>로고매트, 브러쉬 조립매트</span>
							<span class='fs-16 fw600'>서울삼각산초등학교 각 출입구</span>
						</a>
					</div>
				</div>
				<div class="swiper-slide">
					<div class="imgThumb">
						<a href=""><img src="<?php echo $kw_url.'/img/2025/product/gallery4.jpg'; ?>" alt=""></a>
						<a href="" class='d-flex flex-column  align-items-center gap-2 my-3 line-height-1'>
							<span class='fs-20 fw500 pb-1 gray-text'>현관매트</span>
							<span class='fs-16 fw600  pb-1 active-color'>로고매트, 브러쉬 조립매트</span>
							<span class='fs-16 fw600'>서울삼각산초등학교 각 출입구</span>
						</a>
					</div>
				</div>
				<div class="swiper-slide">
					<div class="imgThumb">
						<a href=""><img src="<?php echo $kw_url.'/img/2025/product/gallery5.jpg'; ?>" alt=""></a>
						<a href="" class='d-flex flex-column  align-items-center gap-2 my-3 line-height-1'>
							<span class='fs-20 fw500 pb-1 gray-text'>현관매트</span>
							<span class='fs-16 fw600  pb-1 active-color'>로고매트, 브러쉬 조립매트</span>
							<span class='fs-16 fw600'>서울삼각산초등학교 각 출입구</span>
						</a>
					</div>
				</div>
				
			</div>
		</div>
		<div class="d-flex justify-content-center py-4">
			<a href="" class="border border-dark px-5 py-2 fs-18 fw500  text-center rounded-5 mt-3">시공사례 전체보기</a>
		</div>

	</div>
	<script>

	const kw_main_swiper_gallery = new Swiper('#designGallery .swiper', {
		loop: true,
		slidesPerView: 4,
		spaceBetween: 25,
		loopedSlides: 6,
		autoplay: {
			delay: 5000,
			disableOnInteraction: false,
		},
		// pagination: {
		// 	el: '.swiper-pagination',
		// 	clickable: true,
		// },
		// navigation: {
		// 	nextEl: '.swiper-button-next',
		// 	prevEl: '.swiper-button-prev',
		// },
		watchSlidesProgress: true,
		watchSlidesVisibility: true,
		on: {
			slideChangeTransitionEnd() {
				this.slides.forEach(slide => {
					slide.classList.toggle('dimmed', !slide.classList.contains('swiper-slide-visible'));
				});
			}
		}
		// 추가 옵션 필요시 여기에 작성
	});

</script>
	
</section>