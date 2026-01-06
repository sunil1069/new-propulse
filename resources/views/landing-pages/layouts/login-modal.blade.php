    <div class="modal fade" id="propPulse-login-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog  propPulse-login-modal  modal-fullscreen modal-dialog-centered">
            <div class="modal-content">
                <div class="propPulse-login-form-content">
                    <div class="row">
                        <div class="col-lg-7 col-md-12 d-lg-flex d-none align-items-center">
                            <div class="propPulse-login-form-content-title">
                                <a href="#">
                                    <img loading="lazy" src="{{asset('public-assets/images/propPulse-logo.png')}}" alt="propPulse-logo">
                                </a>
                                <h2>Ready to List The Property</h2>
                                <p>Login to get access to managing your property effortlessly..</p>
                            </div>
                        </div>
                        <div class="col-lg-5 col-md-12">
                            <div class="propPulse-login-form">
                                <div class="propPulse-close-login-modal" data-bs-dismiss="modal" aria-hidden="true">
                                    EXIT<svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                                        <path d="M4.72667 8.39333L5.66667 9.33333L9 6L5.66667 2.66667L4.72667 3.60667L6.44667 5.33333H0V6.66667H6.44667L4.72667 8.39333ZM10.6667 0H1.33333C0.593333 0 0 0.6 0 1.33333V4H1.33333V1.33333H10.6667V10.6667H1.33333V8H0V10.6667C0 11.4 0.593333 12 1.33333 12H10.6667C11.4 12 12 11.4 12 10.6667V1.33333C12 0.6 11.4 0 10.6667 0Z" fill="black"></path>
                                    </svg>
                                </div>
                                <div class="propPulse-login-form-signup">
                                  <!-- <h3>Sign Up</h3>-->
                                    <ul class="signup-tabs">
                                        <li class="active" data-usertype="personal">For Login</li>
                                        <li data-usertype="professional">For Register</li>
                                    </ul>
                                    <form method="POST" action="{{ route('login') }}" id="signup-personal" class="propPulse-user-logins personal">
                                        @csrf
										<div class="propPulse-user-logins-group">
                                            <label for="personal_email">Email</label>
                                            <input type="email" name="email" id="email" placeholder="">
											<div class="invalid-feedback"></div>
											
										</div>
                                        <div class="propPulse-user-logins-group">
                                            <label for="personal_password">Password</label>
                                            <input type="password" name="password" id="password" placeholder="***********">
                                            <i class="fa-solid fa-eye-slash"></i>
                                           <div class="invalid-feedback"></div>
											<div class="forget-option">
                                               <a href="{{ route('customer.forgot-password') }}"> <p class="propPulse-forget-pasword">Forgot password?</p></a>
                                            </div>
											
                                        </div>
										<div class="mb-3">
											<label>User Type</label>
											<div style="display: flex; gap: 8px;" class="mt-2">
												<label for="agent">
													<input type="radio" name="user_type" id="agent" value="agent" checked>
													Agent
												</label>
												<label for="customer">
													<input type="radio" name="user_type" id="customer" value="customer">
													Customer
												</label>
												
											</div>
											 <div class="invalid-feedback" ></div>
										</div>
                                        <div class="propPulse-user-logins-group-checkbox">
                                            <input type="checkbox" name="terms_service" id="terms_service" value="1">
                                            <label for="terms_service">By selecting Continue, you agree to our <a href="#">Terms of Service</a> and acknowledge our <a href="#">Privacy Policy</a>.</label>
                                         
										</div>
										
                                       <button class="propPulse-user-logins-button" id="loginbtn" type="submit">Login</button>
                                    </form>
                                    <form action="{{ route('register') }}" method="POST" id="signup-professional" class="propPulse-user-logins professional propPulse-hide">
                                        @csrf
										<div class="propPulse-user-logins-group">
                                            <label for="professional_email">Email</label>
                                            <input type="email" name="email" id="email" placeholder="">
											 <div class="invalid-feedback" ></div>
										</div>
                                        <div class="propPulse-user-logins-group">
                                            <label for="professional_username">User Name</label>
                                            <input type="text" name="name" id="name" placeholder="">
											 <div class="invalid-feedback" ></div>
										</div>
                                        <div class="propPulse-user-logins-group">
                                            <label for="professional_username">Phone Number</label>
                                            <input type="number" name="phone_number" id="phone_number" placeholder="+256">
											 <div class="invalid-feedback" ></div>
										</div>
                                        <div class="propPulse-user-logins-group">
                                            <label for="professional_password">Password</label>
                                            <input type="password" name="password" id="password" placeholder="***********">
                                            <i class="fa-solid fa-eye-slash"></i>
                                            <div class="invalid-feedback" ></div>
											
                                        </div>
										<div class="propPulse-user-logins-group">
                                            <label for="password_confirmation">Confirm Password</label>
                                            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="***********">
                                            <i class="fa-solid fa-eye-slash"></i>
                                            <div class="invalid-feedback" ></div>
											
                                        </div>
										<!--<div class="forget-option">
                                                <p class="propPulse-forget-pasword">Forgot password?</p>
                                            </div>-->
										<div class="mb-3">
											<label>User Type</label>
											<div style="display: flex; gap: 8px;" class="mt-2">
												<label for="agent">
													<input type="radio" name="user_type" id="agent" value="agent" checked>
													Agent
												</label>
												<label for="buyer">
													<input type="radio" name="user_type" id="buyer" value="buyer">
													Buyer
												</label>
												<label for="seller">
													<input type="radio" name="user_type" id="seller" value="seller">
													Seller
												</label>
											</div>
											 <div class="invalid-feedback" ></div>
										</div>
                                        <div class="propPulse-user-logins-group-checkbox">
                                            <input type="checkbox" name="privacy_policy" id="privacy_policy" value="1">
                                            <label for="privacy_policy">By selecting Continue, you agree to our <a href="#">Terms of Service</a> and acknowledge our <a href="#">Privacy Policy</a>.</label>
                                        </div> 
                                         <button class="propPulse-user-logins-button"  type="submit">Register</button>
                                    </form>
                                    <!--<div class="form-saprater">
                                        <p>or</p>
                                    </div>
                                    <div class="propPulse-user-social-logins">
                                        <a href="#"><i class="fa-brands fa-google"></i> Sign in with Google</a>
                                        <p class="login-user-form-show user-signup-form-triger">Have an account?
                                            <span>Login</span>
                                        </p>
                                    </div>-->
                                </div>
                                <!--<div class="propPulse-login-form-signup propPulse-hide">
                                    <h3>Login</h3>
                                    <form action="{{ route('customer.login.submit') }}" method="post" id="signin-user" class="propPulse-user-logins login ">
                                        @csrf
										<div class="propPulse-user-logins-group">
                                            <label for="email">Email</label>
                                            <input type="email"   placeholder="">
											 @error('email')
												<span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
											@enderror
                                        </div>
                                        <div class="propPulse-user-logins-group">
                                            <label for="password">Password</label>
                                            <input type="password" name="password"  placeholder="***********">
                                            <i class="fa-solid fa-eye-slash"></i>
											 @error('password')
												<span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
											@enderror
                                            <div class="forget-option">
                                               <a href="{{ route('customer.forgot-password') }}"> <p class="propPulse-forget-pasword">Forgot password?</p></a>
                                            </div>
                                        </div>
                                        <div class="propPulse-user-logins-group-checkbox">
                                            <input type="checkbox" name="privacy" id="privacy">
                                            <label for="privacy">By selecting Continue, you agree to our <a href="#">Terms of Service</a> and acknowledge our <a href="#">Privacy Policy</a>.</label>
                                        </div>
                                        <input type="submit" value="Sign In">
                                    </form>
                                    <div class="form-saprater">
                                        <p>or</p>
                                    </div>
                                    <div class="propPulse-user-social-logins">
                                        <a href="#"><i class="fa-brands fa-google"></i> Sign in with Google</a>
                                        <p class="login-user-form-show user-login-form-triger">Have not an account?
                                            <span>Sign Up</span>
                                        </p>
                                    </div>
                                </div>-->
                            </div>
                        </div>
                    </div>
                </div>
                <img class="propPulse-login-form-image" src="{{asset('public-assets/images/login-form-image.png')}}" alt="login">
            </div>
        </div>
    </div>
	