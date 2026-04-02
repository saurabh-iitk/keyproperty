
<section class="our-listing p50">
	<div class="container">
		<div class="row">
			@php
				$BookmarkCategory = Helper::fetch_bookmark_category();
			@endphp

			@foreach ($BookmarkCategory as $category)
				<div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">
					@php
						$bookmarks = Helper::fetch_citywise_bookmark($city_name, $category->id);
					@endphp

					<h5>{{$category->name}}</h5>
					<ul class="order_list list-inline-item">
						@foreach ($bookmarks as $bookmark)
							<li><a href="{{$bookmark->link}}" target="_blank">{{$bookmark->name}}</a></li>
						@endforeach
					</ul>
				</div>
			@endforeach
		</div>
	</div>
</section>