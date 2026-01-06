/*
Template Name: Oreal - Real Estate Admin Dashboard Template
Author: Techzaa
File: chat js
*/
import Swiper from "swiper";
import SimpleBar from "simplebar";

class Chat {

    initStatus() {
        const swiper = new Swiper(".mySwiper", {
            loop: false,
            pagination: '.swiper-pagination',
            paginationClickable: true,
            slidesPerView: 'auto',
            spaceBetween: 8,
            autoHeight: true,
        });
    }

    initChats() {
        const self = this;
        this.chatContainer = document.querySelector('.chat-conversation-list');
        // console.log(this.chatContainer);
        this.simplebar = new SimpleBar(this.chatContainer);

        this.scrollPosition = 0;
        this.scrollToBottom(false);

        const form = document.querySelector('form#chat-form');
        const messageInput = form.querySelector('input');
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const message = messageInput.value;
            if (message.trim().length > 0) {
                messageInput.value = "";
                self.sendMessage(message);
            }

        });

        if (this.simplebar.getScrollElement()) {
            this.simplebar.getScrollElement().onscroll = function (e) {
                self.scrollPosition = e.target.scrollTop;
            }
        }
    }

    sendMessage(message) {
        const self = this;
        const messageNode = this.toNodes(this.createHTMLMessageFromMe(message));
        if (this.simplebar.getContentElement()) {
            this.simplebar.getContentElement().appendChild(messageNode);
            this.simplebar.recalculate();
            this.scrollToBottom();
            setTimeout(function () {
                self.receiveMessage("Server is not connected 😔");
            }, 1000);
        }
    }

    receiveMessage(message) {
        const messageNode = this.toNodes(this.createHTMLMessageFromOther(message));
        this.simplebar.getContentElement().appendChild(messageNode);
        this.simplebar.recalculate();
        this.scrollToBottom();
    }

    createHTMLMessageFromMe(message) {
        const today = new Date();
        const time = today.getHours() + ":" + today.getMinutes() + " " + (today.getHours() > 11 ? "pm" : "am");
        return `<li class="d-flex justify-content-end gap-2 clearfix odd">
                                                  <div class="chat-conversation-text ms-0">
                                                       <div>
                                                            <p class="mb-2">${time} <span class="text-dark fw-medium ms-1">You</span> </p>
                                                       </div>
                                                       <div class="d-flex justify-content-end">
                                                            <div class="chat-conversation-actions dropdown dropstart">
                                                                 <a href="javascript: void(0);" class="pe-1" data-bs-toggle="dropdown" aria-expanded="false"><i class='ri-more-2-fill fs-18'></i></a>
                                                                 <div class="dropdown-menu">
                                                                      <a class="dropdown-item" href="javascript: void(0);">
                                                                           <i class="ri-share-forward-line me-2"></i>Reply
                                                                      </a>
                                                                      <a class="dropdown-item" href="javascript: void(0);">
                                                                           <i class="ri-share-line me-2"></i>Forward
                                                                      </a>
                                                                      <a class="dropdown-item" href="javascript: void(0);">
                                                                           <i class="ri-file-copy-line me-2"></i>Copy
                                                                      </a>
                                                                      <a class="dropdown-item" href="javascript: void(0);">
                                                                           <i class="ri-bookmark-line me-2"></i>Bookmark
                                                                      </a>
                                                                      <a class="dropdown-item" href="javascript: void(0);">
                                                                           <i class="ri-star-line me-2"></i>Starred
                                                                      </a>
                                                                      <a class="dropdown-item" href="javascript: void(0);">
                                                                           <i class="ri-information-2-line me-2"></i>Mark as Unread
                                                                      </a>
                                                                      <a class="dropdown-item" href="javascript: void(0);">
                                                                           <i class="ri-delete-bin-line me-2"></i>Delete
                                                                      </a>
                                                                 </div>
                                                            </div>
                                                            <div class="chat-ctext-wrap">
                                                                 <p> ${message} </p>
                                                            </div>
                                                       </div>
                                                  </div>
                                                  <div class="chat-avatar text-center">
                                                       <img src="/images/users/avatar-1.jpg" alt="" class="avatar rounded-circle">
                                                  </div>
                                             </li>`

    }

    createHTMLMessageFromOther(message) {
        const today = new Date();
        const time = today.getHours() + ":" + today.getMinutes() + " " + (today.getHours() > 11 ? "pm" : "am");
        return `<li class="d-flex gap-2 clearfix">
                                                <div class="chat-avatar text-center">
                                                    <img src="/images/users/avatar-1.jpg" alt="" class="avatar rounded-circle">
                                                </div>
                                                  <div class="chat-conversation-text ms-0">
                                                       <div>
                                                            <p class="mb-2"> <span class="text-dark fw-medium me-1">David</span>${time} </p>
                                                       </div>
                                                       <div class="d-flex justify-content-start">
                                                        <div class="chat-ctext-wrap">
                                                                    <p> ${message} </p>
                                                                </div>
                                                            <div class="chat-conversation-actions dropdown dropstart">
                                                                 <a href="javascript: void(0);" class="pe-1" data-bs-toggle="dropdown" aria-expanded="false"><i class='ri-more-2-fill fs-18'></i></a>
                                                                 <div class="dropdown-menu">
                                                                      <a class="dropdown-item" href="javascript: void(0);">
                                                                           <i class="ri-share-forward-line me-2"></i>Reply
                                                                      </a>
                                                                      <a class="dropdown-item" href="javascript: void(0);">
                                                                           <i class="ri-share-line me-2"></i>Forward
                                                                      </a>
                                                                      <a class="dropdown-item" href="javascript: void(0);">
                                                                           <i class="ri-file-copy-line me-2"></i>Copy
                                                                      </a>
                                                                      <a class="dropdown-item" href="javascript: void(0);">
                                                                           <i class="ri-bookmark-line me-2"></i>Bookmark
                                                                      </a>
                                                                      <a class="dropdown-item" href="javascript: void(0);">
                                                                           <i class="ri-star-line me-2"></i>Starred
                                                                      </a>
                                                                      <a class="dropdown-item" href="javascript: void(0);">
                                                                           <i class="ri-information-2-line me-2"></i>Mark as Unread
                                                                      </a>
                                                                      <a class="dropdown-item" href="javascript: void(0);">
                                                                           <i class="ri-delete-bin-line me-2"></i>Delete
                                                                      </a>
                                                                 </div>
                                                            </div>
                                                       </div>
                                                  </div>

                                             </li>`;
    }


    toNodes(html) {
        return new DOMParser().parseFromString(html, 'text/html').body.childNodes[0]
    }

    scrollToBottom(smooth = true) {
        const self = this;
        if (this.simplebar.getContentElement()) {
            const maxPosition = this.simplebar.getContentElement().scrollHeight - 570;
            const time = smooth ? 10 : 1;
            const interval = setInterval(function () {
                self.scrollPosition += 2;
                self.simplebar.getScrollElement().scrollTop = self.scrollPosition;
                if (self.scrollPosition > maxPosition) clearInterval(interval);
            }, time);
        }
    }

    init() {
        this.initStatus();
        this.initChats();
    }
}

document.addEventListener('DOMContentLoaded', function (e) {
    new Chat().init();
});
