@extends('layouts.main')

@section('title', 'Room')
@section('page_title', 'New room')
@section('body_class', 'room-theme')

@section('content')
 <div class= 'container-fluid'>
   <div class=" d-block d-lg-flex align-items-center justify-content-between mb-5">
					<div class="coin-tabs">
						<ul class="nav nav-tabs d-none" id="ListViewTabLink" role="tablist">
							<li class="nav-item" role="presentation">
								<button class="nav-link active" id="all-status-tab" data-bs-toggle="tab" data-bs-target="#all-status" type="button" role="tab" aria-controls="all-status" aria-selected="true">All Status</button>
							</li>
							<li class="nav-item" role="presentation">
								<button class="nav-link" id="available-tab" data-bs-toggle="tab" data-bs-target="#available" type="button" role="tab" aria-controls="available" aria-selected="false">Available</button>
							</li>
							<li class="nav-item" role="presentation">
								<button class="nav-link" id="soldout-tab" data-bs-toggle="tab" data-bs-target="#soldout" type="button" role="tab" aria-controls="soldout" aria-selected="false">Soldout</button>
							</li>
						</ul>

						<ul class="nav nav-tabs" id="BoxedViewTabLink" role="tablist">
							<li class="nav-item" role="presentation">
								<button class="nav-link active" id="boxed-all-status-tab" data-bs-toggle="tab" data-bs-target="#boxed-all-status" type="button" role="tab" aria-controls="boxed-all-status" aria-selected="true">All Status</button>
							</li>
							<li class="nav-item" role="presentation">
								<button class="nav-link" id="boxed-available-tab" data-bs-toggle="tab" data-bs-target="#boxed-available" type="button" role="tab" aria-controls="boxed-available" aria-selected="false">Available</button>
							</li>
							<li class="nav-item" role="presentation">
								<button class="nav-link" id="boxed-soldout-tab" data-bs-toggle="tab" data-bs-target="#boxed-soldout" type="button" role="tab" aria-controls="boxed-soldout" aria-selected="false">Soldout</button>
							</li>
						</ul>
					</div>
                    	<div class="form-head d-inline-block d-sm-flex align-items-center mt-2 mt-lg-0">
						<select class="form-control default-select style-1 border w-auto">
							<option>Sort by Newest</option>
							<option>Oldest</option>
							<option>Newest</option>
						</select>
						<ul class="grid-tabs nav nav-tabs border-0" id="nav-tab" role="tablist">
							<li class="nav-item">
								<button class="nav-link" id="list-tab" data-bs-toggle="tab" data-bs-target="#list" type="button" role="tab" aria-controls="list" aria-selected="false">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M21.7908 3.01252H8.23302C7.01521 3.01252 6.02441 4.00331 6.02441 5.22263C6.02441 6.44044 7.01521 7.43123 8.23302 7.43123H21.7908C23.0086 7.43123 23.9994 6.44044 23.9994 5.22263C23.9994 4.00327 23.0086 3.01252 21.7908 3.01252Z" fill="#C1C1C1"/>
								<path d="M2.20941 3.01252C0.991172 3.01252 0 4.00364 0 5.22188C0 6.44011 0.991172 7.43123 2.20941 7.43123C3.42764 7.43123 4.41877 6.44011 4.41877 5.22188C4.41877 4.00364 3.42764 3.01252 2.20941 3.01252Z" fill="#C1C1C1"/>
								<path d="M2.20941 9.79064C0.991172 9.79064 0 10.7818 0 12C0 13.2182 0.991172 14.2094 2.20941 14.2094C3.42764 14.2094 4.41877 13.2182 4.41877 12C4.41877 10.7818 3.42764 9.79064 2.20941 9.79064Z" fill="#C1C1C1"/>
								<path d="M2.20941 16.5688C0.991172 16.5688 0 17.5599 0 18.7781C0 19.9964 0.991172 20.9875 2.20941 20.9875C3.42764 20.9875 4.41877 19.9964 4.41877 18.7781C4.41877 17.5599 3.42764 16.5688 2.20941 16.5688Z" fill="#C1C1C1"/>
								<path d="M21.7908 9.79064H8.23302C7.01521 9.79064 6.02441 10.7814 6.02441 12.0007C6.02441 13.2186 7.01521 14.2094 8.23302 14.2094H21.7908C23.0086 14.2094 23.9994 13.2186 23.9994 12.0007C23.9994 10.7814 23.0086 9.79064 21.7908 9.79064Z" fill="#C1C1C1"/>
								<path d="M21.7908 16.5688H8.23302C7.01521 16.5688 6.02441 17.5596 6.02441 18.7789C6.02441 19.9967 7.01521 20.9875 8.23302 20.9875H21.7908C23.0086 20.9875 23.9994 19.9967 23.9994 18.7789C23.9994 17.5596 23.0086 16.5688 21.7908 16.5688Z" fill="#C1C1C1"/>
								</svg>
								</button>
							</li>
							<li class="nav-item">
								<button class="nav-link active" id="boxed-tab" data-bs-toggle="tab" data-bs-target="#boxed" type="button" role="tab" aria-controls="boxed" aria-selected="false">
								<svg  width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M8 1H4C2.34315 1 1 2.34315 1 4V8C1 9.65685 2.34315 11 4 11H8C9.65685 11 11 9.65685 11 8V4C11 2.34315 9.65685 1 8 1Z" fill="#F66F4D"/>
								<path d="M20 1H16C14.3431 1 13 2.34315 13 4V8C13 9.65685 14.3431 11 16 11H20C21.6569 11 23 9.65685 23 8V4C23 2.34315 21.6569 1 20 1Z" fill="#F66F4D"/>
								<path d="M8 13H4C2.34315 13 1 14.3431 1 16V20C1 21.6569 2.34315 23 4 23H8C9.65685 23 11 21.6569 11 20V16C11 14.3431 9.65685 13 8 13Z" fill="#F66F4D"/>
								<path d="M20 13H16C14.3431 13 13 14.3431 13 16V20C13 21.6569 14.3431 23 16 23H20C21.6569 23 23 21.6569 23 20V16C23 14.3431 21.6569 13 20 13Z" fill="#F66F4D"/>
								</svg>
								</button>
							</li>
						</ul>
						<a href="javascript:void(0);" class="btn btn-primary ms-sm-3 ms-0 mt-2 mt-sm-0">Add New Room</a>
					</div>
				</div>


 </div>













@endsection
