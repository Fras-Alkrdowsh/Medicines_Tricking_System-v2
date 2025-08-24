@php
								// جلب أحدث 5 رسائل حسب نوع المستخدم (صيدلي أو مسؤول)
								if(auth('pharmacist')->check()) {
									$headerMessages = \App\Models\Message::where('receiveable_type', 'App\\Models\\Pharmacist')
										->where('receiveable_id', auth('pharmacist')->id())
										->orderBy('created_at', 'desc')
										->with('sendable')
										->limit(5)
										->get();
								} elseif(auth('admin')->check()) {
									$headerMessages = \App\Models\Message::where('receiveable_type', 'App\\Models\\Admin')
										->where('receiveable_id', auth('admin')->id())
										->orderBy('created_at', 'desc')
										->with('sendable')
										->limit(5)
										->get();
								} else {
									$headerMessages = collect();
								}
							@endphp
							<div class="dropdown nav-item main-header-message ">
								<a class="new nav-link" href="#"><svg xmlns="http://www.w3.org/2000/svg" class="header-icon-svgs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg><span class=" pulse-danger"></span></a>
								<div class="dropdown-menu">
									<div class="menu-header-content bg-primary text-right">
										<div class="d-flex">
											<h6 class="dropdown-title mb-1 tx-15 text-white font-weight-semibold">{{ __("pharmacy/messages.mail_title") }}</h6>
											<span class="badge badge-pill badge-warning mr-auto my-auto float-left">{{ __('pharmacy/messages.dropdown_filter') }}</span>
										</div>
										<p class="dropdown-title-text subtext mb-0 text-white op-6 pb-0 tx-12 ">{{ __('pharmacy/messages.inbox_badge') }} {{ $headerMessages->count() }}</p>
									</div>
									<div class="main-message-list chat-scroll">
										@forelse($headerMessages as $msg)
											<a href="{{ route('admin.Messages.index') }}" class="p-3 d-flex border-bottom">
												<div class="drop-img cover-image" data-image-src="{{ $msg->sendable && method_exists($msg->sendable, 'getAvatar') ? $msg->sendable->getAvatar() : URL::asset('admin_assets/img/faces/6.jpg') }}">
													<span class="avatar-status bg-teal"></span>
												</div>
												<div class="wd-90p">
													<div class="d-flex">
														<h5 class="mb-1 name">{{ $msg->sendable ? ($msg->sendable->name ?? $msg->sendable->email ?? '---') : '---' }}</h5>
													</div>
													<p class="mb-0 desc">{{ \Illuminate\Support\Str::limit($msg->message, 40) }}</p>
													<p class="time mb-0 text-left float-right mr-2 mt-2">{{ $msg->created_at->format('M d h:i A') }}</p>
												</div>
											</a>
										@empty
											<div class="p-3 text-center">{{ __('pharmacy/messages.no_messages_to_read') }}</div>
										@endforelse
									</div>
									<div class="text-center dropdown-footer">
										<a href="{{ route('admin.Messages.index') }}">{{ __('pharmacy/messages.inbox_breadcrumb') }}</a>
									</div>
								</div>
							</div>