import Swal from 'sweetalert2/dist/sweetalert2';

//Basic
if (document.getElementById("sweetalert-basic"))
    document.getElementById("sweetalert-basic").addEventListener("click", function () {
        Swal.fire({
            title: 'Any fool can use a computer',
            buttonsStyling: false,
            showCloseButton: false,
            customClass: {
                confirmButton: 'btn btn-primary w-xs mt-2',
            },
        });

    });

//A title with a text under
if (document.getElementById("sweetalert-title"))
    document.getElementById("sweetalert-title").addEventListener("click", function () {
        Swal.fire({
            title: "The Internet?",
            text: "That thing is still around?",
            icon: "question",
            buttonsStyling: false, // Disables SweetAlert2's default button styling
            showCloseButton: false,
            customClass: {
                confirmButton: "btn btn-primary w-xs mt-2", // Use Bootstrap or custom classes here
            },
        });

    });

//Success Message
if (document.getElementById("sweetalert-success"))
    document.getElementById("sweetalert-success").addEventListener("click", function () {
        Swal.fire({
            title: 'Good job!',
            text: 'You clicked the button!',
            icon: 'success',
            showCancelButton: true,
            buttonsStyling: false, // Disables SweetAlert2's default button styling
            showCloseButton: false,
            customClass: {
                confirmButton: 'btn btn-primary w-xs me-2 mt-2', // Custom classes for confirm button
                cancelButton: 'btn btn-danger w-xs mt-2', // Custom classes for cancel button
            },
        });

    });

//error Message
if (document.getElementById("sweetalert-error"))
    document.getElementById("sweetalert-error").addEventListener("click", function () {
        Swal.fire({
            title: 'Oops...',
            text: 'Something went wrong!',
            icon: 'error',
            buttonsStyling: false, // Disables SweetAlert2's default button styling
            footer: '<a href="">Why do I have this issue?</a>',
            showCloseButton: false,
            customClass: {
                confirmButton: 'btn btn-danger w-xs mt-2', // Bootstrap or custom styles for the confirm button
            },
        });

    });


//info Message
if (document.getElementById("sweetalert-info"))
    document.getElementById("sweetalert-info").addEventListener("click", function () {
        Swal.fire({
            title: 'Oops...',
            text: 'Something went wrong!',
            icon: 'info',
            confirmButtonClass: 'btn btn-primary w-xs mt-2',
            buttonsStyling: false,
            footer: '<a href="">Why do I have this issue?</a>',
            showCloseButton: false,
            customClass: {
                confirmButton: 'btn btn-info w-xs mt-2', // Bootstrap or custom styles for the confirm button
            },
        })
    });

//Warning Message
if (document.getElementById("sweetalert-warning"))
    document.getElementById("sweetalert-warning").addEventListener("click", function () {
        Swal.fire({
            title: 'Oops...',
            text: 'Something went wrong!',
            icon: 'warning',
            buttonsStyling: false, // Prevents default button styles
            footer: '<a href="">Why do I have this issue?</a>',
            showCloseButton: false,
            customClass: {
                confirmButton: 'btn btn-warning w-xs mt-2', // Apply custom styles for the confirm button
            },
        });

    });

// long content
if (document.getElementById("sweetalert-longcontent"))
    document.getElementById("sweetalert-longcontent").addEventListener("click", function () {
        Swal.fire({
            imageUrl: 'https://placeholder.pics/svg/300x1500',
            imageHeight: 1500,
            imageAlt: 'A tall image',
            buttonsStyling: false, // Disables SweetAlert2's default button styling
            showCloseButton: false,
            customClass: {
                confirmButton: 'btn btn-primary w-xs mt-2', // Bootstrap or custom styles for the confirm button
            },
        });

    });


//Parameter
if (document.getElementById("sweetalert-params"))
    document.getElementById("sweetalert-params").addEventListener("click", function () {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            buttonsStyling: false, // Disables SweetAlert2's default button styling
            showCloseButton: false,
            customClass: {
                confirmButton: 'btn btn-primary w-xs me-2 mt-2', // Styling for confirm button
                cancelButton: 'btn btn-danger w-xs mt-2', // Styling for cancel button
            },
        }).then(function (result) {
            if (result.value) {
                Swal.fire({
                    title: 'Deleted!',
                    text: 'Your file has been deleted.',
                    icon: 'success',
                    confirmButtonClass: 'btn btn-primary w-xs mt-2',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'btn btn-primary w-xs mt-2', // Styling for confirm button
                    }
                });
            } else if (
                result.dismiss === Swal.DismissReason.cancel
            ) {
                Swal.fire({
                    title: 'Cancelled',
                    text: 'Your imaginary file is safe :)',
                    icon: 'error',
                    confirmButtonClass: 'btn btn-primary mt-2',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'btn btn-primary mt-2', // Styling for confirm button
                    }
                });
            }
        });

    });


//Custom Image
if (document.getElementById("sweetalert-image"))
    document.getElementById("sweetalert-image").addEventListener("click", function () {
        Swal.fire({
            title: 'Sweet!',
            text: 'Modal with a custom image.',
            imageUrl: '/images/logo-sm.png',
            imageHeight: 40,
            buttonsStyling: false, // Disable SweetAlert2's default button styling
            animation: false,
            showCloseButton: false,
            customClass: {
                confirmButton: 'btn btn-primary w-xs mt-2', // Custom class for confirm button
            },
        });

    });
