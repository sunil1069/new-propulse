<?php $__env->startSection('css'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['node_modules/swiper/swiper-bundle.min.css']); ?>
<?php $__env->stopSection(); ?>
<?php
/*
//$conversation = \App\Models\Conversation::where('user_id',1)->get();

foreach($conversation as $row){
//echo "<pre/>"; 
//print_r($row->customer->toArray());
}
*/
?>

<?php $__env->startSection('content'); ?>
<style>
.chat-conversation-list {
    height: calc(100vh - 200px);
    overflow-y: auto;
}
.property-reservationRight {
    display: none; 
}
.property-reservationRight.open {
    display: block;
}

button.close-reservation {
    color: #fff;
}

.online-dot {
    position: absolute;
    bottom: 3px;
    right: 3px;
    width: 12px;
    height: 12px;
    background: #28a745;
    border: 2px solid #fff;
    border-radius: 50%;
}
.chat-box {
    display: flex;
    flex-direction: column;
    height: 100%; /* full height of parent */
}

.chat-conversation-list {
    flex: 1 1 auto;  /* take remaining space */
    overflow-y: auto; /* scroll only the messages */
    padding: 1rem;
}

.chat-input-form {
    flex: 0 0 auto; /* form stays at bottom */
}

</style>

    <div class="messagesGridWrap">
        <div class="messagesListLeft">
            <div class="offcanvas-xxl offcanvas-start h-100" tabindex="-1" id="Contactoffcanvas"
                aria-labelledby="ContactoffcanvasLabel">
                <div class="card position-relative overflow-hidden">
                    <div class="card-header">
                        <form class="chat-search pb-0" id="chatSearchForm">
                            <div class="chat-search-box">
                                <input class="form-control" type="text" id="searchUser" name="search" placeholder="Search ...">
                                <button type="submit" class="btn btn-sm btn-link search-icon p-0 fs-15"><i
                                        class="ri-search-line"></i></button>
                            </div>
                        </form>
                        <a href="#user-setting" class="fs-20" type="button" data-bs-toggle="offcanvas"
                            aria-haspopup="true" aria-expanded="true">
                            <i class="ri-settings-2-line"></i>
                        </a>
                    </div>
                    <div class="card-body">
                        <h4 class="card-title">Active</h4>
                        <div class="swiper mySwiper mt-2">
                            <div class="swiper-wrapper">
                                 <?php $__currentLoopData = $activeUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="swiper-slide avatar">
                                        <a href="#!" class="rounded-circle" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                            <div class="position-relative">
                                              
                                                <img src="<?php echo e(asset('storage/customer/' . ($user->profile_image ?? 'default.jpg'))); ?>" class="rounded-circle flex-shrink-0">

                                               
                                                <?php if($user->isOnline()): ?>
                                                    <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-light border-2 rounded-circle">
                                                        <span class="visually-hidden">Online</span>
                                                    </span>
                                                <?php endif; ?>

                                            </div>
                                        </a>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        <h4 class="card-title mt-3">Message <span class="badge bg-danger badge-pill">3</span></h4>
                        <ul class="nav nav-pills chat-tab-pills">
                            <li class="nav-item">
                                <a href="#chat-list" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                    Chat
                                </a>
                            </li>
                           
                            <li class="nav-item">
                                <a href="#contact-list" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                                    Contact
                                </a>
                            </li>
                        </ul>

                    <div class="tab-content">
                        <div class="tab-pane show active" id="chat-list">

                             <div class="mb-3 chat-setting-height" id="chatList">
                               
                                    <?php $__empty_1 = true; $__currentLoopData = $chats ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <div class="d-flex flex-column h-100 border-bottom">
                                                <a href="#!" class="d-block open-chat userListItem"
                                                data-user-id="<?php echo e($chat->user->id); ?>"
                                                data-booking-id="<?php echo e($chat->booking_id ?? ''); ?>">

                                                    <div class="d-flex align-items-center pb-2 mb-1 rounded">
                                                        <div class="position-relative profileImgBlock">
                                                              <img src="<?php echo e(asset('storage/customer/' . ($chat->user->profile_image ?? 'default.jpg'))); ?>" class="rounded-circle flex-shrink-0">
                                                            
                                                                  <?php if($activeUsers->contains('id', $chat->user->id)): ?>
                                                                        <span class="online-dot"></span>
                                                                    <?php endif; ?>
                                                        </div>

                                                        <div class="d-block ms-2 flex-grow-1 msgProCont">
                                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                                <h5 class="mb-0"> <?php echo e($chat->user instanceof \App\Models\Customer 
                                                                    ? $chat->user->full_name ?? 'No Name' 
                                                                    : $chat->user->name ?? 'No Name'); ?></h5>
                                                                <p class="text-muted fs-12 mb-0">
                                                                <?php echo e($chat->last_time ? \Carbon\Carbon::parse($chat->last_time)->format('h:i A') : ''); ?>

                                                                </p>
                                                            </div>

                                                            <p class="mb-0 text-muted last-message">
                                                                <?php echo e(strlen($chat->last_message) > 25 
                                                                    ? substr($chat->last_message,0,25).'...' 
                                                                    : $chat->last_message); ?>

                                                            </p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <p class="text-muted text-center mt-2">No chats yet</p>
                                        <?php endif; ?>
                            
                                
                            </div> 

                        </div>

                        

                        <div class="tab-pane" id="contact-list">
                            <div class="px-2 mb-3 chat-setting-height" data-simplebar>

                                <div class="d-flex flex-column h-100  border-bottom">
                                    <a href="javascript:void(0)"  id="addNewContactBtn" class="d-block">
                                        <div
                                            class="d-flex align-items-center justify-content-between bg-light bg-opacity-75 p-2 mb-1 rounded">
                                            <div class="position-relative">
                                                <div class="avatar flex-shrink-0">
                                                    <span class="avatar-title bg-primary text-white fs-4 rounded-circle">
                                                        <i class="ri-user-add-line"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="d-block ms-2 flex-grow-1 msgProCont">
                                                <h5 class="mb-0 fw-medium">Add New Contact</h5>
                                            </div>
                                            <iconify-icon icon="solar:qr-code-bold-duotone"
                                                class="fs-20 text-primary"></iconify-icon>
                                        </div>
                                    </a>
                                </div>
                                <div class="d-flex flex-column h-100 border-bottom" id="chatUserList">
                                   <?php $__currentLoopData = $contacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($contact->user): ?> <!-- check customer exists -->
                                        <a href="#!" class="d-block open-chat userListItem" 
                                        data-user-id="<?php echo e($contact->user->id); ?>" 
                                        data-booking-id="<?php echo e($contact->booking_id); ?>"
                                        data-property-id="<?php echo e($contact->property_id ?? ''); ?>"
                                        data-type="contact">

                                            <div class="d-flex align-items-center p-2 mb-1 rounded">
                                                <div class="position-relative profileImgBlock">
                                                     <img src="<?php echo e(asset('storage/customer/' . ($contact->user->profile_image ?? 'default.jpg'))); ?>" class="rounded-circle flex-shrink-0">
                                                    <?php if($activeUsers->contains('id', $contact->user->id)): ?>
                                                        <span class="online-dot"></span>
                                                    <?php endif; ?>
                                                </div>

                                                <div class="d-block ms-2 flex-grow-1 msgProCont">
                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <h5 class="mb-0"><?php echo e($contact->user->full_name ?? 'No Name'); ?></h5>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <p class="mb-0 text-muted d-flex align-items-center gap-1">
                                                            <?php echo e(Str::limit($contact->last_message, 25)); ?>

                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>

                    </div>
                    </div>

                    <div class="offcanvas offcanvas-start position-absolute shadow w-100" data-bs-scroll="true"
                        data-bs-backdrop="false" tabindex="-1" id="user-setting" aria-labelledby="user-settingLabel">
                        <div class="offcanvas-header">
                            <h5 class="offcanvas-title text-truncate w-50" id="user-settingLabel">Profile</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body p-0 h-100" data-simplebar>
                            <div class="d-flex align-items-center justify-content-between me-3">
                                <h4 class="page-title p-3 my-0">Setting</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                    aria-label="Close"></button>
                            </div>
                            <div class="d-flex align-items-center px-3 pb-3 border-bottom">
                                <img src="/images/users/avatar-1.jpg" class="me-2 rounded-circle" height="36"
                                    alt="avatar-1" />
                                <div class="flex-grow-1">
                                    <div class="float-end">
                                        <a href="javascript:void(0);"><i class="ri-qr-code-line fs-20"></i></a>
                                    </div>
                                    <h5 class="my-0 fs-14">Gaston Lapierre</h5>
                                    <p class="mt-1 mb-0 text-muted"><span class="w-75">Hey there! I am using
                                            Chat.</span></p>
                                </div>
                            </div>

                            <div class="px-3 my-3 app-chat-setting">
                                <div class="accordion custom-accordion" id="accordionSetting">
                                    <div class="accordion-item border-0">
                                        <h5 class="accordion-header my-0" id="headingAccount">
                                            <button class="accordion-button px-0 pt-0 collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseAccount"
                                                aria-expanded="false" aria-Diols="collapseAccount">
                                                <span class="d-flex align-items-center">
                                                    <i class="ri-key-line me-3 fs-20"></i>
                                                    <span class="flex-grow-1">
                                                        <span class="fs-14 h5 mt-0 mb-1 d-block">Account</span>
                                                        <span class="mt-1 mb-0 text-muted w-75">Privacy, security, change
                                                            number</span>
                                                    </span>
                                                </span>
                                            </button> <!-- end accordion button -->
                                        </h5> <!-- end accordion header -->
                                        <div id="collapseAccount" class="accordion-collapse collapse"
                                            aria-labelledby="headingAccount" data-bs-parent="#accordionSetting">
                                            <div class="accordion-body pb-0">
                                                <ul class="list-unstyled mb-0">
                                                    <li class="mb-2"><a href="javascript:void(0);"><i
                                                                class="ri-lock-2-line fs-18 me-2"></i>Privacy</a></li>
                                                    <li class="mb-2"><a href="javascript:void(0);"><i
                                                                class="ri-pass-valid-line fs-18 me-2"></i>Security</a></li>
                                                    <li class="mb-2"><a href="javascript:void(0);"><i
                                                                class="ri-verified-badge-line fs-18 me-2"></i>Two-step
                                                            verification</a></li>
                                                    <li class="mb-2"><a href="javascript:void(0);"><i
                                                                class="ri-expand-right-line fs-18 me-2"></i>Change
                                                            number</a></li>
                                                    <li class="mb-2"><a href="javascript:void(0);"><i
                                                                class="ri-error-warning-line fs-18 me-2"></i>Request
                                                            account info</a></li>
                                                    <li><a href="javascript:void(0);"><i
                                                                class="ri-delete-bin-6-line fs-18 me-2"></i>Delete my
                                                            account</a></li>
                                                </ul>
                                            </div> <!-- end accordion body -->
                                        </div> <!-- end accordion collapse -->
                                    </div> <!-- end accordion-item -->
                                    
                                </div>
                            </div>

                        </div>
                    </div>
                </div> <!-- end card -->
            </div>
        </div>




    <div class="messagesBlockContainer">
        <div class="messagesBlockCenter">
            <div class="card position-relative overflow-hidden">

                <div class="card-header">
                    <button class="btn btn-light d-xxl-none d-flex align-items-center px-2 me-2" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#Contactoffcanvas" aria-controls="Contactoffcanvas">
                        <i class="ri-menu-line fs-18"></i>
                    </button>

                    <div class="mesgProfileBlock">
                        <div class="img">
                              <img src="<?php echo e(asset('storage/customer/' . ($activeChat->user->profile_image ?? 'avatar-1.jpg'))); ?>" id="chat_box_img" class="rounded-circle flex-shrink-0" height="36" alt="avatar-4" >

                            
                        </div>
                        <div class="cont">
                            <h5><a id="chatUserName" data-bs-toggle="offcanvas" href="#user-profile" class="text-dark"><?php echo e($activeChat->user->full_name ?? 'No User'); ?></a></h5>
                           <p class="mb-0 fw-medium" id="chatOnlineStatus">
                                <?php if($activeChat): ?>
                                    <?php if($activeChatIsOnline): ?>
                                        Online <i class="ri-circle-fill text-success fs-10"></i>
                                    <?php else: ?>
                                        Offline <i class="ri-circle-fill text-muted fs-10"></i>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>

                  <div class="flex-grow-1">
                    <ul class="list-inline float-end d-flex gap-1 mb-0 align-items-center">

                       <?php if(Auth::guard('web')->check()): ?>

                        
                        <li class="list-inline-item fs-20 dropdown">
                            <a data-bs-toggle="offcanvas" href="#user-profile"
                                class="btn btn-light avatar-sm d-flex align-items-center justify-content-center text-dark fs-20">
                                <iconify-icon icon="solar:user-bold-duotone"></iconify-icon>
                            </a>
                        </li>

                        
                        <li class="list-inline-item fs-20 dropdown d-none d-md-flex">
                            <a href="javascript:void(0);" class="dropdown-toggle arrow-none text-dark"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ri-more-2-fill"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item view-profile" href="javascript:void(0);">
                                    <i class="ri-user-line me-2"></i>View Reservation
                                </a>
                                <a class="dropdown-item" href="javascript:void(0);">
                                    <i class="ri-music-2-line me-2"></i>Media, Links and Docs
                                </a>
                                <a class="dropdown-item" href="javascript:void(0);">
                                    <i class="ri-search-2-line me-2"></i>Search
                                </a>
                                <a class="dropdown-item" href="javascript:void(0);">
                                    <i class="ri-image-line me-2"></i>Wallpaper
                                </a>
                                <a class="dropdown-item" href="javascript:void(0);">
                                    <i class="ri-arrow-right-circle-line me-2"></i>More
                                </a>
                            </div>
                        </li>

                    <?php endif; ?>

                </ul>
            </div>

                </div>

                <div class="chat-box" id="chatBox" >
                    
                    <ul class="chat-conversation-list p-3 chatbox-height">
                    <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php
                        $isHost = $msg->sender_type === 'user';
                        $fileUrl = $msg->attachment ? asset('storage/' . $msg->attachment) : null;
                        $extension = $msg->attachment ? strtolower(pathinfo($msg->attachment, PATHINFO_EXTENSION)) : null;
                    ?>

                    <li class="msgBlockWrap <?php echo e($isHost ? 'msdBlockWrapMe' : 'msdBlockWrapOther'); ?>">
                        <div class="chat-conversation-text">
                            <div class="d-flex <?php echo e($isHost ? 'justify-content-end' : 'justify-content-start'); ?>">
                                <?php if($msg->message_type === 'file' && $fileUrl): ?>
                                    <?php if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
                                        <a href="<?php echo e($fileUrl); ?>" target="_blank" class="chat-ctext-wrap">
                                            <img src="<?php echo e($fileUrl); ?>" class="rounded" style="max-width:120px;">
                                        </a>
                                    <?php else: ?>
                                        <div class="chat-ctext-wrap">
                                            <a href="<?php echo e($fileUrl); ?>" target="_blank" class="text-decoration-none">
                                                <i class="ri-attachment-2 fs-18"></i>
                                                <?php echo e($msg->original_name ?? basename($fileUrl)); ?>

                                            </a>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="chat-ctext-wrap">
                                        <p><?php echo e($msg->body); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="msgDateTime">
                                <?php echo e(\Carbon\Carbon::parse($msg->sent_at)->format('h:i A')); ?>

                            </div>
                        </div>
                    </li>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                   
                       
                    </ul> 

                    <!-- end chat-conversation-list -->
                    <div class="bg-light bg-opacity-50 p-2">
                        <form class="needs-validation" name="chat-form" id="chat-form" enctype="multipart/form-data" data-user-id="<?php echo e(@$contact->user->id); ?>">
                            <div class="row align-items-center">
                                <div class="col mb-2 mb-sm-0 d-flex">
                                    <div class="input-group">
                                        <!-- <a href="javascript:void(0);" class="btn btn-sm btn-primary rounded-start d-flex align-items-center input-group-text">
                                            <i class="ri-emotion-line fs-18"></i>
                                        </a> -->

                                       
                                        <!---
                                            <button type="button" id="emojiBtn" class="btn btn-sm btn-primary rounded-start d-flex align-items-center input-group-text"> <i class="ri-emotion-line fs-18"></i></button>    --->
                                              <input type="text" class="form-control border-0" placeholder="Enter your message" id="chatMessageInput" name="chatmessage">
                                       
                                        <!-- HIDDEN FILE INPUT -->
                                        <input type="file" id="chatAttachment" name="attachment" class="d-none">
                                    </div>
                                </div>
                                <div class="col-sm-auto">
                                    <div class="d-flex gap-2">
                                        <!-- Trigger File Upload -->
                                        <button type="button" id="attachmentBtn" class="btn btn-soft-success btn-sm">
                                            <i class="ri-attachment-2 fs-18"></i>
                                        </button>

                                        <button type="submit" id="sendMessageBtn" class="btn btn-dark btn-sm chat-send">
                                            <i class="icon-send fs-18"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>

                <!-- Profile Start -->
                  <div class="offcanvas offcanvas-end position-absolute shadow border-start" data-bs-scroll="true"
                    data-bs-backdrop="false" tabindex="-1" id="user-profile" aria-labelledby="user-profileLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title text-truncate w-50" id="user-profileLabel">Profile</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body p-0 h-100" data-simplebar>
                        <div class="p-3">
                            <div class="text-center">
                               <img id="chatProfileImage" src="<?php echo e(asset('images/users/' . ($user->profile_image ?? 'avatar-1.jpg'))); ?>"
                                    class="rounded-circle"
                                    width="45"
                                    height="45">
                                <h4></h4>
                                <button class="btn btn-primary btn-sm mt-1"><i class="ri-mail-line me-1"></i>Send Email</button>
                                <p class="text-muted mt-2 fs-14">
                                    Last Interacted: 
                                    <strong class="text-success">
                                        <?php echo e(@$activeChat->user->last_seen ? \Carbon\Carbon::parse($activeChat->user->last_seen)->diffForHumans() : 'Online'); ?>

                                    </strong>
                                </p>
                            </div>

                            <div class="mt-3">
                                <hr>

                                <p class="mt-3 mb-1"><strong><i class="ri-phone-line"></i> Phone Number:</strong></p>
                                <p id="phone_number"><?php echo e($activeChat->user->phone_number ?? 'N/A'); ?></p>

                                <p class="mt-3 mb-1"><strong><i class="ri-map-pin-line"></i> Location:</strong></p>
                                <p id="location" ></p>

                                <p class="mt-3 mb-1"><strong><i class="ri-global-line"></i> Languages:</strong></p>
                                <p id="language"><?php echo e($activeChat->user->languages ?? 'N/A'); ?></p>
                            </div>

                            <h5 class="mt-3">
                                <a href="javascript:void(0);" class="my-0">
                                    <span class="float-end">See All</span>
                                    Shared Photos
                                </a>
                            </h5>
                            <div class="row gx-1 pt-2">
                                <div class="col-4">
                                    <a href="javascript:void(0);">
                                        <img src="/images/small/img-1.jpg" alt="img-1" class="img-fluid rounded">
                                    </a>
                                </div>
                                <div class="col-4">
                                    <a href="javascript:void(0);">
                                        <img src="/images/small/img-2.jpg" alt="img-2" class="img-fluid rounded">
                                    </a>
                                </div>
                                <div class="col-4">
                                    <div class="position-relative overflow-hidden rounded">
                                        <a href="javascript:void(0);">
                                            <img src="/images/small/img-3.jpg" alt="img-3" class="img-fluid rounded">
                                            <div class="bg-overlay bg-dark"></div>
                                            <h3 class="position-absolute top-50 start-50 translate-middle my-0 text-white">+3</h3>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                                                  
                <!-- Profile End -->

            </div> <!-- end card -->
        </div>


        <div class="property-reservationRight">
            <div class="reservationTitle">
                <h4>Reservation</h4>
                <button class="close-reservation"><i class="bi bi-x-lg"></i>✖</button>
            </div>

            <div class="reservationBody">
                <div class="reservProfileWrap">
                    <div class="img"><img src="/images/users/avatar-4.jpg" id="img_reservation" alt="thumb" /></div>
                    <div class="cont">
                        <h5></h5>
                        <p></p>
                    </div>
                </div>

                <div class="propDetailsText">
                    <h5> <span class="color-yellow">.</span> </h5>
                    <p></p>
                </div>

                <hr class="resrvBr" />

                <div class="resvGstDetailBlock">

                   <div class="resvGstDetail">
                        <div class="label">Date</div>
                        <div class="cont resv-date"></div>
                    </div>

                    <div class="resvGstDetail">
                        <div class="label">Days</div>
                        <div class="cont resv-days"></div>
                    </div>

                    <div class="resvGstDetail">
                        <div class="label">Guest</div>
                        <div class="cont resv-guests color-yellow"></div>
                    </div>

                    <div class="resvGstDetail">
                        <div class="label">Total Pay</div>
                        <div class="cont resv-totalpay">¥</div>
                    </div>

                </div>

                <div class="resvGstbtns request-action-btns">
                    <button class="btn btn-secondary approve-request">Approve</button>
                    <button class="btn btn-secondary decline-request">Decline</button>
                </div>

                <hr class="resrvBr" />

                <div class="resvGstDetailBlock">

                    <div class="resvGstTitle">
                        <h5>About Wilson</h5>
                    </div>

                    <div class="resvGstDetail">
                        <div class="label"><i class="icon-start-o"></i>Ratings</div>
                        <div class="cont rating">19 Nov 2025</div>
                    </div>
                    <div class="resvGstDetail">
                        <div class="label"><i class="icon-identity"></i>Identity</div>
                        <div class="cont color-green verified">Verified</div>
                    </div>
                    <div class="resvGstDetail">
                        <div class="label"><i class="icon-joined-in"></i>Joined In</div>
                        <div class="cont joined-in">2016</div>
                    </div>
                    <div class="resvGstDetail">
                        <div class="label"><i class="icon-lives-in"></i>Lives In</div>
                        <div class="cont lives">Toronto, Canada</div>
                    </div>
                    <div class="resvGstDetail">
                        <div class="label"><i class="icon-language"></i>Language</div>
                        <div class="cont language"></div>
                    </div>

                </div>
                <div class="resvGstbtns">
                    <button class="btn btn-secondary">Show Profile</button>
                    <button class="btn btn-secondary">Send or request Money</button>
                    <button class="btn btn-secondary">Call</button>
                </div>

                <hr class="resrvBr" />

                <div class="resvGstDetailBlock">

                    <div class="resvGstTitle">
                        <h5>Booking Details</h5>
                    </div>

                    <div class="resvGstDetail">
                        <div class="label">Guests</div>
                        <div class="cont resv-guests"></div>
                    </div>
                    <div class="resvGstDetail">
                        <div class="label">Check-in</div>
                        <div class="cont check-in"></div>
                    </div>
                    <div class="resvGstDetail">
                        <div class="label">Check-out</div>
                        <div class="cont check-out"></div>
                    </div>
                    <div class="resvGstDetail">
                        <div class="label">Booking Date</div>
                        <div class="cont booking-date"></div>
                    </div>
                    <div class="resvGstDetail">
                        <div class="label">Confirmation code</div>
                        <div class="cont confirm-code"></div>
                    </div>

                    <div class="resvGstDetail">
                        <div class="label">Cancellation Policy</div>
                        <div class="cont cancel-policy"></div>
                    </div>

                </div>

                <div class="resvGstbtns">
                    <button class="btn btn-secondary">Show Calendar</button>
                </div>

                <hr class="resrvBr" />

                <div class="resvGstDetailBlock">

                    <div class="resvGstTitle">
                        <h5>Guest Paid</h5>
                    </div>

                    <div class="resvGstDetail">
                        <div class="label guest-night-count">¥ </div>
                        <div class="cont guest-night-total">¥ </div>
                    </div>
                    <div class="resvGstDetail">
                        <div class="label">Cleaning Fee</div>
                        <div class="cont cleaning-fee">¥ </div>
                    </div>
                    
                    <div class="resvGstDetail">
                        <div class="label">Guest Service Fee</div>
                        <div class="cont guest-service-fee">¥ </div>
                    </div>
                    <div class="resvGstDetail">
                        <div class="label">Tax</div>
                        <div class="cont tax-fee">¥ </div>
                    </div>


                    <div class="resvGstDetail">
                        <div class="label fw-700">Total</div>
                        <div class="cont fw-700 color-yellow guest-fee-total">¥ </div>
                    </div>

                </div>

                <hr class="resrvBr" />

                <div class="resvGstDetailBlock">

                    <div class="resvGstTitle">
                        <h5>Host Payout</h5>
                    </div>

                    <div class="resvGstDetail">
                        <div class="label night-count-price">night room fee</div>
                        <div class="cont night-amount-count">¥ </div>
                    </div>
                    <div class="resvGstDetail">
                        <div class="label cleaning-fee-host">Cleaning Fee</div>
                        <div class="cont cleaning-fees">¥ </div>
                    </div>
                    <div class="resvGstDetail">
                        <div class="label discount-host">Monthly Discount</div>
                        <div class="cont monthly-discount">- ¥ </div>
                    </div>
                    <div class="resvGstDetail">
                        <div class="label host-service">Host service fee(3.0%)</div>
                        <div class="cont host-service-fee">- ¥ </div>
                    </div>
                     

                    <div class="resvGstDetail">
                        <div class="label fw-700">Total</div>
                        <div class="cont fw-700 color-yellow host-total">¥ </div>
                    </div>

                </div>

                <hr class="resrvBr" />

                <div class="resvGstbtns">
                    <button class="btn btn-secondary arrowBtn">VAT Invoice 4387 <i class="icon icon-arrow-down"></i></button>
                    <button class="btn btn-secondary arrowBtn">Transaction History <i class="icon icon-arrow-down"></i></button>
                </div>

            </div>
            
        </div>
        

        </div>
 </div>
 
<div class="modal fade" id="addContactModal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5>Add New Contact</h5>
      </div>

      <div class="modal-body" id="contactUserList">
        <!-- Users loaded via AJAX -->
      </div>
    </div>
  </div>
</div>    
<?php $__env->stopSection(); ?>

<?php $__env->startSection('after-scripts'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/pages/app-chat.js']); ?>
    <script src="https://cdn.socket.io/4.7.5/socket.io.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
const SOCKET_URL = "<?php echo e($socketUrl); ?>";
const authUserId = <?php echo e(auth()->id()); ?>;

let socket = null;
let userId = null;
let selectedBookingId = null;
let selectedPropertyId = null;
let conversationId = <?php echo e($messages->last()?->conversation_id ?? 'null'); ?>;
let lastMessageId = <?php echo e($messages->last()?->id ?? 'null'); ?>;
let pollTimer = null;
let bookingId = null;

const ensureSocket = () => {
    if (typeof io === 'undefined') return null;
    if (socket) return socket;

    const targetUrl = SOCKET_URL || window.location.origin;
    socket = io(targetUrl, { transports: ['websocket', 'polling'] });

    socket.on('connect_error', (err) => console.warn('Socket error', err.message));
    socket.on('chat:message', handleIncomingSocketMessage);

    return socket;
};

const joinConversationRoom = () => {
    const instance = ensureSocket();
    if (instance && conversationId) {
        instance.emit('conversation:join', conversationId);
    }
};

const handleIncomingSocketMessage = (payload) => {
    if (!payload || !conversationId || Number(payload.conversation_id) !== Number(conversationId)) return;
    if (payload.sender_type === 'user' && Number(payload.sender_id) === Number(authUserId)) return;

    appendMessageToDom({
        ...payload,
        body: payload.body ?? payload.message,
        message_type: payload.message_type ?? payload.type ?? 'text',
        attachment: payload.attachment ?? payload.file_url ?? null,
        original_name: payload.original_name ?? payload.file_name ?? null,
        sent_at: payload.sent_at ?? payload.time ?? null,
        is_me: false,
    });
};

const scrollChatToBottom = () => {
    const box = document.querySelector('.chatbox-height');
    if (box) box.scrollTop = box.scrollHeight;
};

const renderMessageContent = (msg) => {
    const messageType = msg.message_type ?? msg.type ?? 'text';
    const attachmentUrl = msg.attachment || msg.file_url || null;
    const extension = msg.extension || (attachmentUrl ? attachmentUrl.split('.').pop().toLowerCase() : null);
    const fileName = msg.original_name || msg.file_name || (attachmentUrl ? attachmentUrl.split('/').pop() : 'Attachment');
    const body = msg.body ?? msg.message ?? '';

    if (messageType === 'file' && attachmentUrl) {
        if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension)) {
            return `<a href="${attachmentUrl}" target="_blank"><img src="${attachmentUrl}" style="max-width:120px; border-radius:4px;" /></a>`;
        }

        let icon = "<i class='ri-attachment-2 fs-18'></i>";
        if (extension === 'pdf') icon = "<i class='ri-file-pdf-fill text-danger fs-18'></i>";
        if (['doc', 'docx'].includes(extension)) icon = "<i class='ri-file-word-fill text-info fs-18'></i>";
        if (['xls', 'xlsx'].includes(extension)) icon = "<i class='ri-file-excel-fill text-success fs-18'></i>";

        return `<a href="${attachmentUrl}" target="_blank" class="text-decoration-none">${icon} ${fileName}</a>`;
    }

    return `<p>${body}</p>`;
};

const appendMessageToDom = (msg, isMineOverride = null) => {
    const isMine = typeof isMineOverride === 'boolean' ? isMineOverride : (!!msg.is_me || msg.sender_type === 'user');
    const formattedTime = msg.sent_at || new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    const chatList = $(".chat-conversation-list");

    chatList.append(`
        <li class="msgBlockWrap ${isMine ? 'msdBlockWrapMe' : 'msdBlockWrapOther'}">
            <div class="chat-conversation-text ms-0">
                <div class="d-flex ${isMine ? 'justify-content-end' : 'justify-content-start'}">
                    <div class="chat-ctext-wrap">${renderMessageContent(msg)}</div>
                </div>
                <div class="msgDateTime">${formattedTime}</div>
            </div>
        </li>
    `);

    lastMessageId = msg.id ?? lastMessageId;
    setTimeout(scrollChatToBottom, 30);
};

function startPolling() {
    if (socket && socket.connected) return;
    if (pollTimer) {
        clearInterval(pollTimer);
    }

    pollTimer = setInterval(function () {
        if (!userId) return;

        const afterParam = lastMessageId ? `?after_id=${lastMessageId}` : '';

        $.ajax({
            url: `/chat/new-messages/${userId}${afterParam}`,
            type: "GET",
            success: function (response) {
                const messages = response.messages ?? response;
                if (!messages || !messages.length) return;

                if (response.conversation_id) {
                    conversationId = response.conversation_id;
                    joinConversationRoom();
                }

                messages.forEach(msg => appendMessageToDom(msg));
            }
        });
    }, 3000);
}

$(document).on("click", ".open-chat", function () {
    userId = $(this).data("user-id");
    selectedBookingId = $(this).data("booking-id");
    selectedPropertyId = $(this).data("property-id");
    bookingId = $(this).data("booking-id");
    $("#chat-form").attr("data-user-id", userId);
      $('a[href="#chat-list"]').tab('show');

        let userItem = $(this);

    if ($("#chatList .userListItem[data-user-id='" + userId + "']").length === 0) {
        $("#chatList").prepend(userItem.clone(true));
    }

    loadChatHistory(userId); 
});

$("#chat-form").on("submit", function(e) {
    e.preventDefault();
   
    let msg = $("#chatMessageInput").val().trim();
    let file = $("#chatAttachment")[0].files[0];
    if (!userId || (!msg && !file)) return;
    
    let formData = new FormData();
    formData.append("_token", "<?php echo e(csrf_token()); ?>");
    formData.append("booking_id", bookingId);
    formData.append("property_id", selectedPropertyId); 
    formData.append("user_id", userId);

    if (msg) formData.append("message", msg);
    if (file) formData.append("attachment", file);
   
    $.ajax({
        url: "/chat/send",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            const payload = {
                ...response,
                id: response.id,
                body: response.message,
                message_type: response.type,
                attachment: response.file_url,
                original_name: response.file_name,
                sender_id: authUserId,
                sender_type: 'user',
                is_me: true,
                sent_at: response.time,
            };

            if (response.conversation_id) {
                conversationId = response.conversation_id;
                joinConversationRoom();
            }

            appendMessageToDom(payload, true);

            const socketInstance = ensureSocket();
            if (socketInstance && conversationId) {
                socketInstance.emit('chat:message', {
                    ...payload,
                    conversation_id: conversationId,
                });
            }

            let userItem = $(`.userListItem[data-user-id="${response.user_id}"]`);

            if (userItem.length) {
                userItem.find(".last-message").text(
                    response.type === "file" ? "📎 Attachment" : response.message
                );
    
                if ($("#chat-list .userListItem[data-user-id='" + response.user_id + "']").length === 0) {
                    $("#chat-list").prepend(userItem);
                }
            }

            $("#chatMessageInput").val("");
            $("#chatAttachment").val("");
          
        }
    });
});

function loadChatHistory(userId) {
    $.ajax({
        url: "/chat/history/" + userId,
        type: "GET",
        success: function(response) {
            if (response.is_online) {
                $("#chatOnlineStatus").html(`Online <i class="ri-circle-fill text-success fs-10"></i>`);
            } else {
                $("#chatOnlineStatus").html(`Offline <i class="ri-circle-fill text-muted fs-10"></i>`);
            }

            if (response.user && response.user.full_name) {

                $(".messagesBlockContainer .mesgProfileBlock #chatUserName").text(response.user.full_name);
                $("#chat_box_img").attr(
                    "src", `/storage/customer/${response.user.profile_image ?? 'avatar-1.jpg'}`
                );

                $("#user-profile #chatUserName").text(response.user.full_name);
                $("#chatProfileImage").attr(
                    "src", `/images/users/${response.user.profile_image ?? 'avatar-1.jpg'}`
                );
                
                $("#user-profile h4").text(response.user.full_name);
                $("#user-profile #phone_number").text(response.user.phone_number ?? "N/A");
                $("#user-profile #location").text(
                    `${response.user.city ?? ''}, ${response.user.country ?? ''}`.trim().replace(/^,|,$/g, "")
                );
                $("#user-profile #language").text(response.user.languages ?? "N/A");
            }

            if (response.conversation_id) {
                conversationId = response.conversation_id;
                joinConversationRoom();
            }

            let messages = response.messages || []; 
            let chatList = $(".chat-conversation-list");
            chatList.html(""); 

            if (messages.length === 0) {
                chatList.html('<p class="text-muted">No messages yet.</p>');
                lastMessageId = null;
                startPolling();
                return;
            }

            messages.forEach(msg => appendMessageToDom(msg));

            lastMessageId = messages[messages.length - 1].id;
            startPolling();
        }
    });
}


function formatTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleTimeString([], {
        hour: "2-digit",
        minute: "2-digit",
        hour12: true
    });
}

$("#attachmentBtn").click(function () {
    $("#chatAttachment").click();
});


$(document).on("click", ".view-profile", function () {
    if (!selectedBookingId) {
        alert("No booking selected");
        return;
    }

    $.ajax({
        url: "/booking/reservation-details/" + selectedBookingId,
        type: "GET",
        success: function (res) {
            let booking = res.selectedBookingData;

            if (booking.request_type === "instant" || booking.status !== "PENDING_APPROVAL") {
                $(".request-action-btns").hide();
            } else {
                $(".request-action-btns").show();
            }


            let checkIn = new Date(booking.checkin_date).toLocaleDateString('en-GB');
            let checkOut = new Date(booking.checkout_date).toLocaleDateString('en-GB');
            let bookingdate = new Date(booking.created_at).toLocaleDateString('en-GB');


            let guest_night_price = booking.property.weekdayprice;
            let total_nights = booking.nights;
            let totalNightCost = guest_night_price * total_nights;

            $(".reservProfileWrap .cont h5").text(booking.guest.name);
            $("#img_reservation").attr(
                    "src", `/images/users/${booking.guest.profile_image ?? 'avatar-1.jpg'}`
            );

            // Property Details
            $(".propDetailsText h5").text(booking.property?.title ?? "Property");
            $(".propDetailsText p").text(booking.property?.description ?? "");
            $(".resv-date").text(checkIn + " to " + checkOut);
            $(".resv-days").text(booking.nights + " Days");
            $(".resv-guests").text(booking.guests + " Guest");
            $(".resv-totalpay").text("¥ " + (booking.total_cents / 100).toFixed(2));
            $(".check-in").text(checkIn);
            $(".check-out").text(checkOut);
            $(".booking-date").text(bookingdate);
            $(".confirm-code").text(booking.code);
            $(".cancel-policy").text(booking.cancel_policy.charAt(0).toUpperCase() + booking.cancel_policy.slice(1));
            $(".guest-night-count").text(`¥ ${guest_night_price} x ${total_nights} nights`);
            $(".guest-night-total").text("¥ " + (totalNightCost).toFixed(2));
            $(".cleaning-fee").text("¥ 0");
            $(".guest-service-fee").text("¥ 0");
            $(".guest-fee-total").text("¥ " + (booking.total_cents / 100).toFixed(2)); 
            $(".tax-fee").text("¥ " + (booking.tax_cents / 100).toFixed(2)); 
            $(".night-count-price").text(`¥ ${guest_night_price} x ${total_nights} nights`);
            $(".night-amount-count").text("¥ " + (totalNightCost).toFixed(2));
            $(".cleaning-fees").text("¥ 0");
            $(".monthly-discount").text("- ¥ " + res.discount.toFixed(2));
            $(".host-service-fee").text("- ¥ " + res.hostFee.toFixed(2));
            $(".host-total").text("¥ " + res.hostPayout.toFixed(2)); 

            $(".resvGstDetail .rating").text(booking.guest.created_at ? new Date(booking.guest.created_at).toLocaleDateString() : "-");
            $(".resvGstDetail .verified").text(booking.guest.email_verified_at ? "Verified" : "Not Verified");
            $(".resvGstDetail .lives").text(`${booking.guest.city ?? "-"}, ${booking.guest.country ?? "-"}`);
           if (booking.guest.created_at) {
                const date = new Date(booking.guest.created_at);
                const options = { day: '2-digit', month: 'short', year: 'numeric' };
                $(".resvGstDetail .joined-in").text(date.toLocaleDateString('en-US', options));
            } else {
                $(".resvGstDetail .joined-in").text("-");
            } 
           $(".resvGstDetail .language").text(booking.guest.languages);

           $(".property-reservationRight").addClass("open");
        },
        error: function () {
            alert("Reservation details not found.");
        }
    });

});
$(document).on("click", ".userListItem", function () {
    $(".property-reservationRight").removeClass("open");
});

$(document).on("click", ".close-reservation", function () {
    $(".property-reservationRight").removeClass("open");
});

const actOnBookingRequest = (actionType) => {
    if (!selectedBookingId) {
        alert("Select a booking first to continue.");
        return;
    }

    const url =
        actionType === "accept"
            ? `/api/bookings/${selectedBookingId}/accept`
            : `/api/bookings/${selectedBookingId}/decline`;

    $.ajax({
        url,
        type: "POST",
        data: { _token: "<?php echo e(csrf_token()); ?>" },
        success: function (response) {
            alert(
                actionType === "accept"
                    ? "Booking approved. Awaiting guest payment."
                    : "Booking request declined."
            );
            $(".property-reservationRight").removeClass("open");
            if (response.status === "ACCEPTED") {
                $(".request-action-btns").hide();
            }
        },
        error: function () {
            alert("Unable to update booking right now.");
        }
    });
};

$(document).on("click", ".approve-request", function () {
    actOnBookingRequest("accept");
});

$(document).on("click", ".decline-request", function () {
    actOnBookingRequest("decline");
});

$(function() {
    const $i = $('#chatMessageInput'), $b = $('#emojiBtn'),
          $p = $('<div>').css({position:'absolute',border:'1px solid #ccc',background:'#fff',padding:5,display:'none','z-index':9999}).appendTo('body'),
          emojis = ['😀','😃','😄','😁','😆','😅','😂','🤣','😊','😇'];
    emojis.forEach(e => $('<span>').text(e).css({cursor:'pointer','font-size':20,margin:2}).click(()=>{$i.val($i.val()+e).focus();$p.hide()}).appendTo($p));
    $b.click(e=>{e.stopPropagation();const o=$b.offset();$p.css({top:o.top+$b.outerHeight(),left:o.left}).toggle()});
    $(document).click(e=>{if(!$(e.target).closest($p).length&&!$(e.target).is($b))$p.hide()});
});

$(document).ready(function () {
    $("#searchUser").on("input", function () {
        if ($(this).val().trim() === "") {
           return;
        }
    });
    $("#chatSearchForm").on("submit", function (e) {
        e.preventDefault();

        let keyword = $("#searchUser").val();
        let activeTab = $(".chat-tab-pills .nav-link.active").attr("href");

        let targetContainer = (activeTab === "#chat-list") 
                                ? $("#chatList") 
                                : $("#chatUserList");

        $.ajax({
            url: "<?php echo e(route('chat.search')); ?>",
            method: "GET",
            data: { search: keyword, tab: activeTab },
            success: function (response) {
                targetContainer.html("");

                if(response.length === 0){
                    targetContainer.html(`<p class="text-muted p-2">No result found</p>`);
                    return;
                }

                response.forEach(user => {
                    let html = `
                    <a href="#!" class="d-block open-chat userListItem"
                        data-user-id="${user.id}"
                        data-booking-id="${user.booking_id ?? ''}"
                        data-property-id="${user.property_id ?? ''}">
                        
                        <div class="d-flex align-items-center p-2 mb-1 rounded">
                            <div class="position-relative profileImgBlock">
                                <img src="${user.avatar}" 
                                    style="width:40px; height:40px; border-radius:50%; object-fit:cover;">
                            </div>

                            <div class="d-block ms-2 flex-grow-1 msgProCont">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h5 class="mb-0">${user.name}</h5>
                                     <p class="text-muted fs-12 mb-0">${user.last_time ?? ""}</p>
                                </div>
                                <p class="mb-0 text-muted">${user.last_message ?? ""}</p>
                            </div>
                        </div>
                    </a>
                    `;
                    targetContainer.append(html);
                });
            }
        });
    });
});

<?php if($activeChat): ?>
document.addEventListener('DOMContentLoaded', () => {
    userId = <?php echo e($activeChat->user->id); ?>;
    bookingId = <?php echo e($activeChat->booking_id ?? 'null'); ?>;
    selectedBookingId = bookingId;
    ensureSocket();
    joinConversationRoom();
    loadChatHistory(userId);
});
<?php endif; ?>

$('#addNewContactBtn').on('click', function () {

    $.get('/chat/contacts/available', function (customers) {
        console.log('customer', customers);
        let html = '';

        customers.forEach(customer => {
            html += `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>${customer.full_name}</span>
                    <button class="btn btn-sm btn-primary add-contact"
                        data-id="${customer.id}">
                        Add
                    </button>
                </div>
            `;
            });

        $('#contactUserList').html(html);
        $('#addContactModal').modal('show');
    });

});

$(document).on('click', '.add-contact', function() {
    let contactId = $(this).data('id');

    $.post('/chat/contacts/add', { contact_id: contactId, _token: "<?php echo e(csrf_token()); ?>" }, function(res) {
            console.log('new data', res);
        if (res.status) {
         
            let user = res.user;
            let html = `
                <a href="#!" class="d-block open-chat userListItem" 
                   data-user-id="${user.id}" data-booking-id="" data-property-id="">
                    <div class="d-flex align-items-center p-2 mb-1 rounded">
                        <div class="position-relative profileImgBlock">
                            <img src="${user.profile_image}" class="rounded-circle flex-shrink-0">
                        </div>
                        <div class="d-block ms-2 flex-grow-1 msgProCont">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h5 class="mb-0">${user.full_name}</h5>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="mb-0 text-muted d-flex align-items-center gap-1"></p>
                            </div>
                        </div>
                    </div>
                </a>
            `;
            $('#chatUserList').prepend(html); 
            $('#addContactModal').modal('hide'); 
        }
    });
});



</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.vertical', ['title' => 'Messages', 'subTitle' => 'Real Estate'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/apps/messages.blade.php ENDPATH**/ ?>