@extends('landing-pages.layouts.app')
@section('content')
 @include("layouts.partials/message")
        <div class="propPulse-contact-hero">
            <div class="container position-relative">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="propPulse-contact-banner-cont">
                            <div class="text-heading pt-16 pb-16">
                                <h1>Get in touch <br/>with our team</h1>
                                <p>We're here to help you. Shae your query with our friendly team 24/7.</p>
                            </div>

                            <div class="propPulse-form-container-style2 mt-5">
                                <div class="propPulse-form-style2-form-inputs">
								
                                    <form action="{{route('save-contact-us')}}" method="POST">
									@csrf
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="propPulse-user-form-group">
                                                    <label for="f-name">First Name</label>
                                                    <input type="text" id="first_name" name="first_name" placeholder="Enter Your First Name">
													@if($errors->has('first_name'))
														<span style="color:red">
													{{ $errors->first('first_name') }}
														</span>
													@endif
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="propPulse-user-form-group">
                                                    <label for="l-name">Last Name</label>
                                                    <input type="text" id="last_name" name="last_name" placeholder="Enter Your Last Name">
													@if($errors->has('last_name'))
														<span style="color:red">
													{{ $errors->first('last_name') }}
														</span>
													@endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="propPulse-user-form-group">
                                                    <label for="email">Email</label>
                                                    <input type="email" id="email" name="email" placeholder="Enter Your Email">
													@if($errors->has('email'))
														<span style="color:red">
													{{ $errors->first('email') }}
														</span>
													@endif
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="propPulse-user-form-group">
                                                    <label for="phone">Phone</label>
                                                    <input type="text" id="phone" name="phone" placeholder="Enter Your Phone Number">
													@if($errors->has('phone'))
														<span style="color:red">
													{{ $errors->first('phone') }}
														</span>
													@endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="propPulse-user-form-group">
                                            <label for="user-content">Message</label>
                                            <textarea id="message" name="message"></textarea>
											@if($errors->has('message'))
														<span style="color:red">
													{{ $errors->first('message') }}
														</span>
													@endif
                                        </div>

                                        <div class="btn-wrap">
                                            <input type="submit" value="Submit">
                                        </div>
                                    </form>
                                    
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <div class="col-lg-6">
                        <div class="propPulse-home3-hero-img-right">
                            <img src="{{asset('public-assets/images/contact-banner.png')}}" alt="Contact banner image">
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <div class="contact-details-block-wrap pt-100 pb-100">
            <div class="container ">
                <div class="text-heading pt-16 pb-16 text-center secTitle mb-4">
                    <h3>We'd love to here from you</h3>
                    <p>You Can also reach us anytime via below details</p>
                </div>
                <div class="row">
                    <div class="col-lg-3">
                        <div class="contact-block">
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="60.011" height="60.001" viewBox="0 0 60.011 60.001">
  <path id="Union_1" data-name="Union 1" d="M4.5,59.808a5.994,5.994,0,0,1-2.735-1.57,6.143,6.143,0,0,1-.752-.914A6.065,6.065,0,0,1,.457,56.3,5.952,5.952,0,0,1,0,54c0-.139,0-.279.014-.418s.024-.276.044-.414.043-.274.072-.41.062-.272.1-.407L2.93,42.9l-.3-.671A30.294,30.294,0,0,1,1.48,39.271,29.476,29.476,0,0,1,.165,33.141,30.014,30.014,0,0,1,0,29.993L.012,30A29.819,29.819,0,0,1,2.373,18.335a30.017,30.017,0,0,1,55.276,0A29.937,29.937,0,0,1,51.214,51.2a30.134,30.134,0,0,1-9.537,6.437,29.967,29.967,0,0,1-14.815,2.2,29.434,29.434,0,0,1-3.1-.5,29.844,29.844,0,0,1-3.033-.822,30.592,30.592,0,0,1-2.957-1.144l-.671-.3-9.449,2.7A6,6,0,0,1,6.062,60H6A5.939,5.939,0,0,1,4.5,59.808ZM28.039,4.074A25.963,25.963,0,0,0,6.653,41.343a3.607,3.607,0,0,1,.223.584,3.369,3.369,0,0,1,.112.6,3.223,3.223,0,0,1-.105,1.189L4.1,53.446A2,2,0,0,0,4.09,54.5a2.038,2.038,0,0,0,.2.486,1.985,1.985,0,0,0,.324.424l-.013.016A2,2,0,0,0,6.011,56c.045,0,.091,0,.137-.005s.093-.009.139-.016.093-.014.14-.024.091-.02.136-.032L16.3,53.141a3.223,3.223,0,0,1,1.189-.105,3.4,3.4,0,0,1,.6.112,3.686,3.686,0,0,1,.589.223,25.87,25.87,0,0,0,9.347,2.543A26.212,26.212,0,0,0,32.9,55.84a26.731,26.731,0,0,0,4.844-.988A25.613,25.613,0,0,0,54.808,37.942a26.59,26.59,0,0,0,1.2-7.1,26,26,0,0,0-7.6-19.227A26.06,26.06,0,0,0,30,4Q29.022,4,28.039,4.074Zm1.625,38.914a8.7,8.7,0,0,1-7.27-3.891,1.991,1.991,0,0,1,.551-2.77,2.057,2.057,0,0,1,1.1-.328,2,2,0,0,1,1.672.89A4.727,4.727,0,0,0,29.66,39h.789a4.723,4.723,0,0,0,3.941-2.11,1.99,1.99,0,0,1,2.77-.55l.011-.013a1.977,1.977,0,0,1,.852,1.27,2,2,0,0,1-.3,1.5,8.7,8.7,0,0,1-7.269,3.891ZM39,25a2,2,0,1,1,4,0,2,2,0,1,1-4,0ZM17,25a2,2,0,1,1,4,0,2,2,0,1,1-4,0Z"/>
</svg>
                            </div>
                            <div class="cont">
                                <h5>Chat to sales</h5>
                                <p>Speak to our team.</p>
                                <a href="#">sales@propPulse.com</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="contact-block">
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="68.879" height="60.501" viewBox="0 0 68.879 60.501">
  <path id="Path_166" data-name="Path 166" d="M45.926,3.5c15.21,0,27.308,11.108,27.308,25.451,0,8.474-5.087,14.493-9.553,18.181V58.8a1.861,1.861,0,0,1-.705,1.493l0,0a1.427,1.427,0,0,1-.845.284,1.4,1.4,0,0,1-.63-.153l0,0a36.109,36.109,0,0,1-10.268-8.639,30.919,30.919,0,0,1-6.1.8c-7.667,0-14.135-2.325-18.714-6.464a22.6,22.6,0,0,1-7.234-17.171C19.179,14.4,30.8,3.5,45.926,3.5Zm0,3.557c-13.6,0-23.637,9.452-23.637,21.891A18.736,18.736,0,0,0,28.5,43.431c3.97,3.524,9.7,5.6,16.626,5.6a31.7,31.7,0,0,0,6.357-.888H51.5a1.454,1.454,0,0,1,1.449.563v0a32.107,32.107,0,0,0,7.63,7.031V46.242a1.868,1.868,0,0,1,.672-1.464c4.1-3.23,8.88-8.573,8.88-15.83,0-12.2-10.52-21.895-24.2-21.895ZM15.493,29.068a1.542,1.542,0,0,1,1.945,1.16,1.856,1.856,0,0,1-1.011,2.233h0a14.66,14.66,0,0,0-6.508,4.107A8.989,8.989,0,0,0,7.957,42.6c0,4.2,3.524,7.747,5.7,9.456a1.862,1.862,0,0,1,.676,1.464v5.563a11.343,11.343,0,0,0,3.65-3.1v0a1.455,1.455,0,0,1,1.456-.563h0c.488.108.964.255,1.435.4h0a8.332,8.332,0,0,0,2.247.481A13.175,13.175,0,0,0,32.55,53v0a1.447,1.447,0,0,1,2.175.378,1.97,1.97,0,0,1-.327,2.491h0a16.153,16.153,0,0,1-11.268,3.988,10.155,10.155,0,0,1-3.056-.6h0c-.159-.049-.3-.091-.457-.136a15.579,15.579,0,0,1-4.171,3.392,9.679,9.679,0,0,1-2.348.949h-.007a1.383,1.383,0,0,1-.306.037,1.425,1.425,0,0,1-.981-.4,1.884,1.884,0,0,1-.575-1.382V54.4C7.2,51,4.855,46.866,4.855,42.6A12.973,12.973,0,0,1,7.52,34.3a17.446,17.446,0,0,1,7.967-5.23l.007,0Z" transform="translate(-4.605 -3.247)" stroke="#000" stroke-width="0.5"/>
</svg>
                            </div>
                            <div class="cont">
                                <h5>Chat to support</h5>
                                <p>We're here to help.</p>
                                <a href="#">support@propPulse.com</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="contact-block">
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="44.991" height="60.001" viewBox="0 0 44.991 60.001">
  <path id="Union_2" data-name="Union 2" d="M20.63,59.022,4.085,35.446a22.514,22.514,0,1,1,36.857,0L24.4,59.022a2.3,2.3,0,0,1-3.768,0ZM9.759,8.19A19.179,19.179,0,0,0,6.814,33.531L22.514,55.9l15.7-22.373A19.18,19.18,0,0,0,9.759,8.19Zm1.014,14.255A11.741,11.741,0,1,1,22.514,34.186,11.741,11.741,0,0,1,10.773,22.445Zm3.334,0a8.407,8.407,0,1,0,8.407-8.407A8.407,8.407,0,0,0,14.107,22.445Z"/>
</svg>
                            </div>
                            <div class="cont">
                                <h5>Visit Us</h5>
                                <p>Visit our office HQ.</p>
                                <a href="#">View on Google Map</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="contact-block">
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="60.001" height="60.001" viewBox="0 0 60.001 60.001">
  <path id="Path_169" data-name="Path 169" d="M60.388,65.02A58.505,58.505,0,0,1,5.031,9.664a4.4,4.4,0,0,1,4.4-4.639l10.038.008A4.377,4.377,0,0,1,23.74,8.349l3.006,10.436a4.29,4.29,0,0,1-.665,3.806l-3.2,4.4a1.242,1.242,0,0,0-.1,1.365h0A46.541,46.541,0,0,0,41.751,47.293a1.244,1.244,0,0,0,1.309-.127l4.4-3.2a4.29,4.29,0,0,1,3.806-.665l10.561,3.042v-.005a4.383,4.383,0,0,1,3.19,4.239l.008,10.038a4.4,4.4,0,0,1-4.638,4.4ZM24.3,45.753A55.2,55.2,0,0,0,60.547,61.9,1.272,1.272,0,0,0,61.9,60.617V54.273h0V50.579a1.245,1.245,0,0,0-.929-1.233v-.005L50.411,46.3a1.235,1.235,0,0,0-1.118.2l-4.4,3.2a4.357,4.357,0,0,1-4.676.316A49.39,49.39,0,0,1,20.038,29.833h0a4.346,4.346,0,0,1,.314-4.675c.526-.724,3.335-4.373,3.433-4.931a1.294,1.294,0,0,0-.035-.586L20.7,9.077a1.247,1.247,0,0,0-1.233-.929c-1.784,0-10.052-.114-10.549.1A1.288,1.288,0,0,0,8.146,9.5,55.209,55.209,0,0,0,24.3,45.753Z" transform="translate(-5.025 -5.025)" fill-rule="evenodd"/>
</svg>
                            </div>
                            <div class="cont">
                                <h5>Call us</h5>
                                <p>Mon-Fri from 9am-5pm.</p>
                                <a href="#">+1(123)-000-1246</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection