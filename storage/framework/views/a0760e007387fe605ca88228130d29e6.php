<?php $__env->startSection('content'); ?>
<link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
<style>
/* Card must be flex */
.chat-box {
    display: flex;
    flex-direction: column;
    height: calc(100vh - 250px); /* adjust if needed */
    overflow: hidden;
}

/* Message list must scroll */
.chat-conversation-list {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    padding-bottom: 10px;
}

/* Prevent messages from breaking layout */
.chat-ctext-wrap {
    max-width: 75%;
    word-wrap: break-word;
    word-break: break-word;
    white-space: normal;
    width: 312px;
}

/* Right aligned messages */
.msdBlockWrapMe .chat-ctext-wrap {
    margin-left: auto;
}

/* Ensure li stays inside */
.msgBlockWrap {
    list-style: none;
    margin-bottom: 10px;
}
.chat-ctext-wrap {
    max-width: 75%;
    padding: 8px 12px;
    border-radius: 12px;
    background: #f7eae2;
    word-break: break-word;
    white-space: normal;
}
.msdBlockWrapMe {
    justify-content: flex-end; /* customer messages on right */
}

.msdBlockWrapHost {
    justify-content: flex-start; /* host messages on left */
}

.customerMessage {
    background-color: #DCF8C6; /* light green */
    color: #000;
    padding: 5px 10px;
    border-radius: 8px;
    max-width: 70%;
}

.hostMessage {
    background-color: #fff; /* white */
    color: #000;
    border: 1px solid #ddd;
    padding: 5px 10px;
    border-radius: 8px;
    max-width: 70%;
}

button#attachmentBtn {
    background-color: #dff5df;
}

</style>
<div class="contarea-main pb-5">
	<div class="container">
		<div class="pageTitleHeader">
			<div class="pageTitle">
				<h4>Messages</h4>
				<p>Guest Lorem ipsum is placeholder text commonly used in the graphic</p>
			</div>
		</div>

		<div class="messagesGridWrap">


        	<div class="messagesListLeft">
            <div class="position-relative h-100">
                <div class="card position-relative overflow-hidden">
                    <div class="card-header">
                        <form class="chat-search pb-0" id="chatSearchForm">
                            <div class="chat-search-box">
                                <input class="form-control" type="text" id="searchUser" name="search" placeholder="Search ...">
                                <button type="submit" class="btn btn-sm search-icon p-0 fs-15"><i class="icon-search"></i></button>
                            </div>
                        </form>
                        <a href="#user-setting" class="fs-20" type="button" data-bs-toggle="offcanvas" aria-haspopup="true" aria-expanded="true"> <i class="icon-gear"></i></a>
                    </div>
                    <div class="card-body">
                        <h4 class="card-title mt-2">Active</h4>
                        <div class="activeUserWrap">
                        	   <?php $__empty_1 = true; $__currentLoopData = $activeUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
							<div class="activeUser activeBadge">
								<img
									src="<?php echo e(asset('images/users/' . ($user->profile_image ?? 'avatar-1.jpg'))); ?>"
									class="avatar rounded-circle"
									title="<?php echo e($user->name); ?>"
								>
							</div>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
							<p class="text-muted small">No active users</p>
						<?php endif; ?>
                        </div>
                        

                       <h4 class="card-title mt-4">
                        Message
                        <?php if($totalUnreadMessages > 0): ?>
                            <span class="badge bg-danger badge-pill">
                                <?php echo e($totalUnreadMessages); ?>

                            </span>
                        <?php endif; ?>
                    </h4>
                        <ul class="nav nav-pills chat-tab-pills">
                            <li class="nav-item">
                                <a href="#chat-list" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                    All
                                </a>
                            </li>
                           
                            <li class="nav-item">
                                <a href="#contact-list" data-bs-toggle="tab" aria-expanded="true" class="nav-link">Unread</a>
                            </li>
                        </ul>

                    <div class="tab-content pt-3">
                        <div class="tab-pane show active" id="chat-list">

                             <div class="SideChatHeightWrap chat-setting-height" id="chatList">
                               	
                               
                                            <?php $__empty_1 = true; $__currentLoopData = $allChats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
											<a href="#!"
											class="open-chat userListItem text-decoration-none"
											data-user-id="<?php echo e($chat->user->id); ?>"
											data-user-name="<?php echo e($chat->user->name); ?>"
											data-user-img="<?php echo e(asset('images/users/' . ($chat->user->profile_image ?? 'avatar-1.jpg'))); ?>"
											data-booking-id="<?php echo e($chat->booking_id ?? ''); ?>">
											<div class="chatUserBlock <?php echo e(optional($activeChat)->user->id === $chat->user->id ? 'active' : ''); ?>">
											
												<div class="img <?php echo e(optional($chat->user->last_seen)?->gt(now()->subMinutes(2)) ? 'statusActive' : ''); ?>">
													<img src="<?php echo e(asset('images/users/' . ($chat->user->profile_image ?? 'avatar-1.jpg'))); ?>"
														class="rounded-circle">
												</div>

												<div class="cont">
													<div class="contHead">
														<h5 class="mb-0"><?php echo e($chat->user->name); ?></h5>

														<?php if($chat->last_time): ?>
															
															<span class="time"><?php echo e($chat->last_time ? \Carbon\Carbon::parse($chat->last_time)->format('h:i A') : ''); ?></span>
														<?php endif; ?>
													</div>

													<p class="mesgtext"><?php echo e(Str::limit($chat->last_message, 30)); ?></p>
												</div>
												
											</div>
											</a>
										<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
											<p class="text-muted text-center mt-3">No chats yet</p>
										<?php endif; ?>

										    <!-- <p class="text-muted text-center mt-2">No chats yet</p> -->
                            </div> 

                        </div>

                        

                        <div class="tab-pane" id="contact-list">
                           <div class="SideChatHeightWrap chat-setting-height" id="chatList">
                               	
                               
                                            
								<?php $__empty_1 = true; $__currentLoopData = $unreadChats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
									<div class="chatUserBlock">

										<div class="img statusActive">
											<img src="<?php echo e(asset('images/users/' . ($chat->user->profile_image ?? 'avatar-1.jpg'))); ?>"
												class="rounded-circle">
										</div>

										<div class="cont">
											<div class="contHead">
												<h5 class="mb-0"><?php echo e($chat->user->name); ?></h5>
												<span class="badge bg-danger"><?php echo e($chat->unread_count); ?></span>
											</div>

											<p class="mesgtext"><?php echo e(Str::limit($chat->last_message, 30)); ?></p>
										</div>

									</div>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
									<p class="text-muted text-center mt-3">No unread messages</p>
								<?php endif; ?>
                                           <!-- <p class="text-muted text-center mt-2">No chats yet</p> -->
                                        
                            
                                
                            </div> 
                        </div>

                    </div>
                    </div>
                    
                    
                    
                    
                    <div class="offcanvas offcanvas-start position-absolute  w-100" data-bs-scroll="true"
                        data-bs-backdrop="false" tabindex="-1" id="user-setting" aria-labelledby="user-settingLabel">
                        <div class="offcanvas-header">
                            <h5 class="offcanvas-title text-truncate w-50" id="user-settingLabel">Profile</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body p-0 h-100" data-simplebar>
                            
                        	<div class="px-3">
	                            <div class="chatUserBlock pt-0">
		                        	<div class="img">
		                        		<img src="/images/users/avatar-1.jpg" class="rounded-circle flex-shrink-0">
		                        	</div>
		                        	<div class="cont">
		                        		<div class="contHead">
		                        			<h5 class="mb-0"><a href="#!" class="open-chat userListItem">John Doe</a></h5>
		                        		</div>
		                        		<p class="mesgtext">Hey there! I am using Chat. </p>
		                        	</div>
		                        </div>
	                        </div>
                            

                            <div class="px-3 my-3 app-chat-setting myProfileSide">

                            	<div class="btnWrap flex-wrap">
									<a class="btn btn-outline-dark arrowBtn w-100" href="#">Privacy Settings</a>
									<a class="btn btn-outline-dark arrowBtn w-100" href="#">Security Settings</a>
									<a class="btn btn-outline-dark arrowBtn w-100" href="#">Two-step verification</a>
									<a class="btn btn-outline-dark arrowBtn w-100" href="#">Change Number</a>
									<a class="btn btn-outline-dark arrowBtn w-100" href="#">Request Account Info</a>
									<a class="btn btn-outline-dark arrowBtn w-100" href="#">Delete My Account</a>
								</div>
                                
                            </div>

                        </div>
                    </div>
					
                </div> <!-- end card -->

            </div>
        </div>




        <div class="messagesBlockContainer">
        	<div class="messagesBlockCenter">
        		<div class="card position-relative">
        			<div class="card-header">
	                    <button class="btn btn-light d-xxl-none d-flex align-items-center px-2 me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#Contactoffcanvas" aria-controls="Contactoffcanvas">
	                        <i class="ri-menu-line fs-18"></i>
	                    </button>

	                    <div class="mesgProfileBlock">
	                        <div class="img">
	                            <img src="https://japanbnb.galaxychamps.in/images/users/avatar-8.jpg" id="chat_box_img" class="me-2 rounded" height="36" alt="avatar-4">    
	                        </div>
	                        <div class="cont">
	                            <h5><a id="chatUserName" data-bs-toggle="offcanvas" href="#user-profile" class="text-dark"><?php echo e($activeChat?->user?->name ?? 'Select a conversation'); ?></a></h5>
	                            <p class="mb-0 fw-medium color-green" id="chatOnlineStatus">Active</p>
	                        </div>
	                    </div>

	                    <div class="flex-grow-1">
	                        <ul class="list-inline float-end d-flex gap-1 mb-0 align-items-center">
	                            

	                            <!-- <li class="list-inline-item fs-20 dropdown">
	                                <a data-bs-toggle="offcanvas" href="#user-profile" class="btn btn-light avatar-sm d-flex align-items-center justify-content-center text-dark fs-20"><i class="icon-user-profile-o"></i></a>
	                            </li> -->

	                            <!-- <li class="list-inline-item fs-20 dropdown d-none d-md-flex">
	                                <a href="javascript: void(0);" class="dropdown-toggle arrow-none text-dark" data-bs-toggle="dropdown" aria-expanded="false">
	                                    <i class="icon-v-dots"></i>
	                                </a>
	                                <div class="dropdown-menu dropdown-menu-end">
	                                   <a class="dropdown-item view-profile" href="javascript:void(0);"><i class="ri-user-line me-2"></i>View Reservation</a>
	                                    <a class="dropdown-item" href="javascript: void(0);"><i class="ri-music-2-line me-2"></i>Media, Links and Docs</a>
	                                    <a class="dropdown-item" href="javascript: void(0);"><i class="ri-search-2-line me-2"></i>Search</a>
	                                    <a class="dropdown-item" href="javascript: void(0);"><i class="ri-image-line me-2"></i>Wallpaper</a>
	                                    <a class="dropdown-item" href="javascript: void(0);"><i class="ri-arrow-right-circle-line me-2"></i>More</a>
	                                </div>
	                            </li> -->
	                        </ul>
	                    </div>
                	</div>


                <div class="chat-box" id="chatBox" >
                    <ul class="chat-conversation-list p-3 chatbox-height msgChatbox-height">
						  <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $isCustomer = $msg->sender_type === 'customer' && $msg->sender_id === auth('customer')->id();
                                $isHost = $msg->sender_type === 'user'; // host message
                            ?>

                            <?php
                                $fileUrl = $msg->attachment ? asset('storage/' . $msg->attachment) : null;
                                $extension = $msg->attachment ? strtolower(pathinfo($msg->attachment, PATHINFO_EXTENSION)) : null;
                            ?>

                            <li class="msgBlockWrap <?php echo e($isCustomer ? 'msdBlockWrapMe' : 'msdBlockWrapHost'); ?>">
                                <div class="chat-conversation-text">
                                    <div class="d-flex <?php echo e($isCustomer ? 'justify-content-end' : 'justify-content-start'); ?>">
                                        <?php if($msg->message_type === 'file' && $fileUrl): ?>
                                            <?php if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
                                                <a href="<?php echo e($fileUrl); ?>" target="_blank">
                                                    <img src="<?php echo e($fileUrl); ?>" width="120" class="rounded shadow">
                                                </a>
                                            <?php else: ?>
                                                <div class="chat-ctext-wrap <?php echo e($isCustomer ? 'customerMessage' : 'hostMessage'); ?>">
                                                    <a href="<?php echo e($fileUrl); ?>" target="_blank" class="text-decoration-none">
                                                        <i class="ri-attachment-2 fs-18"></i>
                                                        <?php echo e($msg->original_name ?? basename($fileUrl)); ?>

                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <div class="chat-ctext-wrap <?php echo e($isCustomer ? 'customerMessage' : 'hostMessage'); ?>">
                                                <p><?php echo e($msg->body); ?></p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="msgDateTime"><?php echo e(\Carbon\Carbon::parse($msg->sent_at)->format('h:i A')); ?></div>
                                </div>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                 </ul> 

                    <!-- end chat-conversation-list -->
                    <div class="bg-light bg-opacity-50">
                        <form class="needs-validation" name="chat-form" id="chat-form" enctype="multipart/form-data" data-user-id="<?php echo e(@$contact->user->id); ?>">
                            <div class="row align-items-center">
                                <div class="col mb-2 mb-sm-0 d-flex">
                                    <div class="input-group">
                                        <!-- <a href="javascript:void(0);" class="btn btn-sm btn-primary rounded-start d-flex align-items-center input-group-text">
                                            <i class="ri-emotion-line fs-18"></i>
                                        </a> -->

                                       
                                        <!---
                                            <button type="button" id="emojiBtn" class="btn btn-sm btn-primary rounded-start d-flex align-items-center input-group-text"> <i class="ri-emotion-line fs-18"></i></button>    --->
                                               <input type="text" class="form-control border-0" placeholder="Write a Message" id="chatMessageInput" name="chatmessage">
                                       
                                        <!-- HIDDEN FILE INPUT -->
                                        <input type="file" id="chatAttachment" name="attachment" class="d-none">
                                    </div>
                                </div>
                                <div class="col-sm-auto">
                                    <div class="d-flex gap-2">
                                        <!-- Trigger File Upload -->
                                        <button type="button" id="attachmentBtn" class="btn btn-soft-success btn-sm">
                                            <i class="ri-attachment-2 fs-18 text-success" style="font-size: 21px; color: #28a745;"></i>
                                        </button>

                                        <button type="submit" id="sendMessageBtn" class="btn btn-dark btn-sm chat-send">
                                            <i class="fa fa-paper-plane fs-18" ></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>


        		</div>
        	</div>
        </div>



        </div>
	</div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.socket.io/4.7.5/socket.io.min.js" crossorigin="anonymous"></script>
<script>
const SOCKET_URL = "<?php echo e($socketUrl); ?>";
const AUTH_CUSTOMER_ID = <?php echo e(auth('customer')->id() ?? 'null'); ?>;

let socket = null;
let userId = null;
let bookingId = null;
let conversationId = <?php echo e($activeChat && $activeChat->conversation ? $activeChat->conversation->id : 'null'); ?>;
let lastMessageId = <?php echo e($messages->last()?->id ?? 'null'); ?>;
let pollTimer = null;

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

    if (payload.sender_type === 'customer' && Number(payload.sender_id) === Number(AUTH_CUSTOMER_ID)) {
        return;
    }

    appendMessageToDom({
        ...payload,
        body: payload.body ?? payload.message,
        message_type: payload.message_type ?? payload.type ?? 'text',
        attachment: payload.attachment ?? payload.file_url ?? null,
        original_name: payload.original_name ?? payload.file_name ?? null,
        sent_at: payload.sent_at ?? payload.time ?? null,
    });
};

const scrollChatToBottom = () => {
    const box = document.querySelector('.chatbox-height');
    if (box) {
        box.scrollTop = box.scrollHeight;
    }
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
    const isMine = typeof isMineOverride === 'boolean' ? isMineOverride : !!msg.is_me;
    const formattedTime = msg.sent_at || new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    const chatList = $('.chat-conversation-list');

    chatList.append(`
        <li class="msgBlockWrap ${isMine ? 'msdBlockWrapMe' : 'msdBlockWrapHost'}">
            <div class="chat-conversation-text">
                <div class="d-flex ${isMine ? 'justify-content-end' : 'justify-content-start'}">
                    <div class="chat-ctext-wrap">
                        ${renderMessageContent(msg)}
                    </div>
                </div>
                <div class="msgDateTime">${formattedTime}</div>
            </div>
        </li>
    `);

    lastMessageId = msg.id ?? lastMessageId;
    setTimeout(scrollChatToBottom, 30);
};

const startPolling = () => {
    if (socket && socket.connected) return; // prefer socket when available

    if (pollTimer) clearInterval(pollTimer);

    pollTimer = setInterval(() => {
        if (!userId) return;

        const afterParam = lastMessageId ? `&after_id=${lastMessageId}` : '';

        $.ajax({
            url: `/chat/guest/new-messages/${userId}?booking_id=${bookingId}${afterParam}`,
            type: 'GET',
            success: (response) => {
                if (!response || !response.messages || !response.messages.length) return;

                if (response.conversation_id) {
                    conversationId = response.conversation_id;
                    joinConversationRoom();
                }

                response.messages.forEach((msg) => appendMessageToDom(msg));
            }
        });
    }, 3000);
};

const loadChatHistory = (selectedUserId, selectedBookingId) => {
    $.ajax({
        url: `/chat/guest/history/${selectedUserId}?booking_id=${selectedBookingId}`,
        type: "GET",
        success: function(response) {
            console.log('load history 23 data', response);

            if (response.is_online) {
                $("#chatOnlineStatus").html(`Online <i class="ri-circle-fill text-success fs-10"></i>`);
            } else {
                $("#chatOnlineStatus").html(`Offline <i class="ri-circle-fill text-muted fs-10"></i>`);
            }

            if (response.user && response.user.full_name) {

                $(".messagesBlockContainer .mesgProfileBlock #chatUserName").text(response.user.full_name);
                $("#chat_box_img").attr(
                    "src", `/images/users/${response.user.profile_image ?? 'avatar-1.jpg'}`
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

            const messages = response.messages || []; 
            const chatList = $(".chat-conversation-list");
            chatList.html(""); 

            if (response.conversation_id) {
                conversationId = response.conversation_id;
                joinConversationRoom();
            }

            if (messages.length === 0) {
                chatList.html('<p class="text-muted">No messages yet.</p>');
                lastMessageId = null;
                startPolling();
                return;
            }

            messages.forEach(msg => appendMessageToDom(msg));

            // set lastMessageId = id of last message we rendered
            lastMessageId = messages[messages.length - 1].id;
            startPolling();
        }
    });
};

$(document).on("click", ".open-chat", function (e) {
    e.preventDefault();

    userId   = $(this).data("user-id");   
    bookingId = $(this).data("booking-id");

    let userName = $(this).data("user-name");
    let userImg  = $(this).data("user-img");
    $("#chat-form").attr("data-user-id", userId);
  
    $("#chatUserName").text(userName);
    $("#chat_box_img").attr("src", userImg);

    $("#chatOnlineStatus").text("Loading...");

    $(".chatUserBlock").removeClass("active");
    $(this).find(".chatUserBlock").addClass("active");

    loadChatHistory(userId, bookingId);
});


$("#chat-form").on("submit", function(e) {
    e.preventDefault();

    let msg = $("#chatMessageInput").val().trim();
    let file = $("#chatAttachment")[0].files[0];
        
    if (!userId || (!msg && !file)) return;

    let formData = new FormData();
    formData.append("_token", "<?php echo e(csrf_token()); ?>");
    formData.append("user_id", userId);
    formData.append("booking_id", bookingId);
    if (msg) formData.append("message", msg);
    if (file) formData.append("attachment", file);
   
    $.ajax({
        url: "/chat/send/guest",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            console.log('new history',response);
            const messagePayload = {
                ...response,
                id: response.id,
                body: response.message,
                message_type: response.type,
                attachment: response.file_url,
                original_name: response.file_name,
                sender_id: AUTH_CUSTOMER_ID,
                sender_type: 'customer',
                is_me: true,
                sent_at: response.time,
            };

            if (response.conversation_id) {
                conversationId = response.conversation_id;
                joinConversationRoom();
            }

            appendMessageToDom(messagePayload, true);

            const socketInstance = ensureSocket();
            if (socketInstance && conversationId) {
                socketInstance.emit('chat:message', {
                    ...messagePayload,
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

$("#attachmentBtn").click(function () {
    $("#chatAttachment").click();
});


<?php if(isset($activeChat) && $activeChat): ?>

    document.addEventListener("DOMContentLoaded", function () {

        userId    = <?php echo e($activeChat->user->id); ?>;
        bookingId = <?php echo e($activeChat->booking_id); ?>;

        ensureSocket();
        joinConversationRoom();
        loadChatHistory(userId, bookingId);

        $(".userListItem[data-user-id='<?php echo e($activeChat->user->id); ?>']")
            .find(".chatUserBlock")
            .addClass("active");
    });

<?php endif; ?>

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('landing-pages.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/twilio.galaxychamps.in/public/proppulse/resources/views/landing-pages/messages.blade.php ENDPATH**/ ?>