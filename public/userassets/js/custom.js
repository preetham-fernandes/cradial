$(document).ready(function () {
    // Your custom jQuery code here

    // >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>> Enable dragging for alphabet images
    // $(".alphabet-grid img").draggable({
    //     revert: "invalid",
    //     helper: "clone",
    //     cursor: "move"
    // });
    // $(".alphabet-grid img").draggable({
    //     revert: "invalid",
    //     helper: "clone",
    //     cursor: "move"
    // });

    // // Enable dropping for charm slots
    // $(".charm-place li div").droppable({
    //     accept: ".alphabet-grid img, .charm-place li div img",
    //     hoverClass: "drop-hover",
    //     drop: function (event, ui) {
    //         let existingImg = $(this).children("img");

    //         // Remove existing image before placing a new one
    //         if (existingImg.length > 0) {
    //             existingImg.remove();
    //         }
    //         // Remove existing image before placing a new one
    //         if (existingImg.length > 0) {
    //             existingImg.remove();
    //         }

    //         // Clone and place the new image
    //         $(this).html(ui.helper.clone().css({ width: "100%", height: "100%" }));
    //         // Clone and place the new image
    //         $(this).html(ui.helper.clone().css({ width: "100%", height: "100%" }));

    //         // Make the newly dropped image draggable (so it can be removed)
    //         $(this).children("img").draggable({
    //             revert: "invalid",
    //             helper: "clone",
    //             cursor: "move"
    //         });
    //     }
    // });
    //         // Make the newly dropped image draggable (so it can be removed)
    //         $(this).children("img").draggable({
    //             revert: "invalid",
    //             helper: "clone",
    //             cursor: "move"
    //         });
    //     }
    // });

    // // Enable removal of alphabets when clicked/tapped
    // $(".charm-place li div").on("click touchstart", "img", function () {
    //     $(this).remove();
    // });


    // // >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>> Form Charm Necklace
    // $(".necklace-grid img").draggable({
    //     revert: "invalid",
    //     helper: "clone",
    //     cursor: "move"
    // });

    //  // Make charm slots droppable
    //  $(".charmnecklace").droppable({
    //     accept: ".necklace-grid img, .charmnecklace img", // Accept new and existing items
    //     hoverClass: "drop-hover",
    //     drop: function (event, ui) {
    //         let existingImg = $(this).children("img");

    //         // Remove existing image before placing a new one
    //         if (existingImg.length > 0) {
    //             existingImg.remove();
    //         }

    //         // Clone and place the new image
    //         $(this).html(ui.helper.clone().css({ width: "100%", height: "100%" }));

    //         // Make the newly dropped image draggable (so it can be removed)
    //         $(this).children("img").draggable({
    //             revert: "invalid",
    //             helper: "clone",
    //             cursor: "move"
    //         });
    //     }
    // });

    // // Make charm slots draggable to allow removal
    // $(".charmnecklace").on("click touchstart", "img", function () {
    //     $(this).remove(); // Remove the image when clicked
    // });



    // >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>> HQ Charm bracelate custome page
    // $(".bracelate-grid img").draggable({
    //     revert: "invalid",
    //     helper: "clone",
    //     cursor: "move"
    // });

    // $(".charmbracelate-place div").droppable({
    //     accept: ".bracelate-grid img, .charmbracelate-place div img",
    //     hoverClass: "drop-hover",
    //     drop: function (event, ui) {
    //         let existingImg = $(this).children("img");

    //         // Remove existing image before placing a new one
    //         if (existingImg.length > 0) {
    //             existingImg.remove();
    //         }

    //         // Clone and place the new image
    //         $(this).html(ui.helper.clone().css({ width: "100%", height: "100%" }));

    //         // Make the newly dropped image draggable (so it can be removed)
    //         $(this).children("img").draggable({
    //             revert: "invalid",
    //             helper: "clone",
    //             cursor: "move"
    //         });
    //     }
    // });

    // Enable removal of alphabets when clicked/tapped
    // $(".charmbracelate-place div").on("click touchstart", "img", function () {
    //     $(this).remove();
    // });


    // >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>> Phone charm custome page

    // $(".bracelate-grid img").draggable({
    //     revert: "invalid",
    //     helper: "clone",
    //     cursor: "move"
    // });

    // $(".phonecharm-place ").droppable({
    //     accept: ".bracelate-grid img, .phonecharm-place  img",
    //     hoverClass: "drop-hover",
    //     drop: function (event, ui) {
    //         let existingImg = $(this).children("img");

    //         // Remove existing image before placing a new one
    //         if (existingImg.length > 0) {
    //             existingImg.remove();
    //         }

    //         // Clone and place the new image
    //         $(this).html(ui.helper.clone().css({ width: "100%", height: "100%" }));

    //         // Make the newly dropped image draggable (so it can be removed)
    //         $(this).children("img").draggable({
    //             revert: "invalid",
    //             helper: "clone",
    //             cursor: "move"
    //         });
    //     }
    // });

    // // Enable removal of alphabets when clicked/tapped
    // $(".phonecharm-place ").on("click touchstart", "img", function () {
    //     $(this).remove();
    // });
//////////////////////////////////////////////////////////////////////////////////////////////////////



    // Example: Hide an element with id 'example'
    $('#example').hide();

    $(".catgeoryowl").owlCarousel({
        dots: false,
        
        responsive: {
            0: {
                items: 4,
                loop: false,
                stagePadding: 25,
            },
            400: {
                items: 5,
                margin: 0,
                stagePadding: 10,
                loop: false,
            },
            600: {
                items: 5,
                margin: 20,
            },
            1000: {
                items: 7,
                margin: 100,
                stagePadding: 60,
            }
        }
    });
  
    $(".productdetail").owlCarousel({
        dots: true,
        nav: false,
        loop: true,
        autoplay: true,
        autoplayTimeout: 6000,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1,
                
            },
            400: {
                items: 1,
                
            },
            600: {
                items: 1,
             
            },
            1000: {
                items: 1,
                
            }
        }
    });


    $(".bannerslider").owlCarousel({

        loop: true,
        margin: 10,
        nav: false,
        dots: true,
        autoplay: true,
        autoplayTimeout: 8000,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1
            },
            400: {
                items: 1
            },
            600: {
                items: 1
            },
            1000: {
                items: 1
            }
        }
    });

    //  $(".necklaceowl").owlCarousel({

    //     loop: false,
    //     margin: 20,
    //     nav: false,
    //     dots: false,
    //     autoplay: true,
    //     autoplayTimeout: 8000,
    //     autoplayHoverPause: true,
    //     responsive: {
    //         0: {
    //             items: 2,
    //             stagePadding: 50,
    //         },
    //         400: {
    //             items: 2.5,
    //             stagePadding: 30,
    //         },
    //         600: {
    //             items: 3
    //         },
    //         1000: {
    //             items: 6
    //         }
    //     },
        
    // });

    

    $(".related-product").owlCarousel({

        loop: false,
        margin: 10,
        nav: false,
        dots: false,
        autoplay: false,
        // autoplayTimeout: 3000,
        // autoplayHoverPause: true,
        responsive: {
            0: {
                items: 2
            },
            400: {
                items: 2
            },
            600: {
                items: 3
            },
            1000: {
                items: 6
            }
        }
    });

    $(".gift-box").owlCarousel({

        loop: true,
        margin: 10,
        nav: false,
        dots: true,
        autoplay: true,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1
            },
            400: {
                items: 1
            },
            600: {
                items: 1
            },
            1000: {
                items: 1
            }
        }
    });

    $(".necklace-cat").owlCarousel({

        loop: false,
        margin: 10,
        nav: false,
        dots: false,
       
        responsive: {
            0: {
                margin: 30,
                items: 3, 
                stagePadding: 20
            },
            400: {

                margin: 30,
                items: 3, 
                stagePadding: 20
            },
            600: {
                items: 4,
                margin: 20,
            },
            1000: {
                items: 5
            }
        }
    });


    // Show overlay when search box is shown
// Show overlay when search box is shown
$('#searchBox').on('show.bs.collapse', function () {
    $('#darkOverlay').fadeIn();
});

// Hide overlay when search box is hidden
$('#searchBox').on('hide.bs.collapse', function () {
    $('#darkOverlay').fadeOut();
});

$('#darkOverlay').on('click', function () {
    $('#searchBox').collapse('hide');
});

    

    // document.addEventListener("DOMContentLoaded", function () {
        const carousels = [
            { selector: '.stainnecklaceowl', target: '.neckowlsec', owl: null, initialized: false },
            { selector: '.giftboxowl', target: '.giftboxsec', owl: null, initialized: false },
            { selector: '.earringowl', target: '.earrsec', owl: null, initialized: false },
            { selector: '.steelbraceletowl', target: '.steelbraceletsec', owl: null, initialized: false },
            { selector: '.steelearringowl', target: '.steelearringsec', owl: null, initialized: false },
            { selector: '.charmneckowl', target: '.charmnecksec', owl: null, initialized: false },
            { selector: '.charmearringowl', target: '.charmearringsec', owl: null, initialized: false },
            { selector: '.ringsowl', target: '.ringssec', owl: null, initialized: false },
        ];
    
        // Iterate through each carousel and set up IntersectionObserver for each one
        carousels.forEach(carousel => {
            const target = document.querySelector(carousel.target);
            if (!target) {
                // console.error(`❌ Target section (${carousel.target}) not found`);
                return;
            }
    
            // IntersectionObserver to detect when the section comes into view
            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !carousel.initialized) {
                        // console.log(`✅ ${carousel.target} is visible, initializing ${carousel.selector}`);
    
                        // Initialize the carousel if it's not already initialized
                        if ($(carousel.selector).length > 0) {
                            if (!carousel.owl) {
                                carousel.owl = $(carousel.selector).owlCarousel({
                                    loop: false,
                                    margin: 20,
                                    nav: false,
                                    dots: false,
                                    autoplay: true,
                                    autoplayTimeout: 8000,
                                    autoplayHoverPause: true,
                                    responsive: {
                                        0: { items: 2, stagePadding: 50 },
                                        400: { items: 2.5, stagePadding: 20 },
                                        600: { items: 3 },
                                        1000: { items: 6 }
                                    }
                                });
                            }
    
                            // Refresh and play autoplay for each carousel
                            carousel.owl.trigger('refresh.owl.carousel');
                            carousel.owl.trigger('play.owl.autoplay');
                        } else {
                            // console.error(`❌ ${carousel.selector} not found in DOM`);
                        }
    
                        // Mark this carousel as initialized
                        carousel.initialized = true;
                    }
                });
            }, {
                threshold: 0.3 // Adjust as necessary
            });
    
            observer.observe(target); // Start observing the section
        });
    // });


    // Get elements
    const giftBoxPopup = document.getElementById('giftBoxPopup');
    // const openPopupBtn = document.querySelector('.add-gift-box-btn');
    const closePopupBtn = document.getElementById('closePopup');
    const cardOptions = document.querySelectorAll('#cardOptions .option');
    const giftBoxOptions = document.querySelectorAll('#giftBoxOptions .option');
    const addToCartBtn = document.getElementById('addToCartBtn');
    const cardMessage = document.getElementById('cardMessage');

    // Variables to store selected options
    let selectedCard = null;
    let selectedGiftBox = null;

    // Open the popup
    // openPopupBtn.addEventListener('click', () => {
    //     giftBoxPopup.style.display = 'flex';
    // });

    // Close the popup
    closePopupBtn.addEventListener('click', () => {
        giftBoxPopup.style.display = 'none';
    });

    // Close the popup when clicking outside the content
    window.addEventListener('click', (e) => {
        if (e.target === giftBoxPopup) {
            giftBoxPopup.style.display = 'none';
        }
    });

    // Select card option
    cardOptions.forEach(option => {
        option.addEventListener('click', () => {
            // Remove previous selection
            cardOptions.forEach(opt => opt.classList.remove('selected'));
            // Add selected state
            option.classList.add('selected');
            // Update selected card
            selectedCard = {
                name: option.getAttribute('data-name'),
                price: option.getAttribute('data-price')
            };
        });
    });

    // Select gift box option
    giftBoxOptions.forEach(option => {
        option.addEventListener('click', () => {
            // Remove previous selection
            giftBoxOptions.forEach(opt => opt.classList.remove('selected'));
            // Add selected state
            option.classList.add('selected');
            // Update selected gift box
            selectedGiftBox = {
                name: option.getAttribute('data-name'),
                price: option.getAttribute('data-price')
            };
        });
    });

    // Handle Add To Cart button
    // addToCartBtn.addEventListener('click', () => {
    //     if (selectedCard && selectedGiftBox) {
    //         const cardMsg = cardMessage.value.trim();
    //         alert(`
    //   Selected Card: ${selectedCard.name} (Rs.${selectedCard.price})
    //   Selected Gift Box: ${selectedGiftBox.name} (Rs.${selectedGiftBox.price})
    //   Message: ${cardMsg ? cardMsg : "No message provided"}
    // `);

    //         // Add logic to send this data to the cart or server
    //         giftBoxPopup.style.display = 'none';
    //     } else {
    //         alert("Please select both a card and a gift box before proceeding.");
    //     }
    // });



    // Function to update the Order Summary
    // function updateOrderSummary() {
    //     const cardName = selectedCard ? selectedCard.name : "None";
    //     const cardPrice = selectedCard ? parseFloat(selectedCard.price) : 0;
    //     const giftBoxName = selectedGiftBox ? selectedGiftBox.name : "None";
    //     const giftBoxPrice = selectedGiftBox ? parseFloat(selectedGiftBox.price) : 0;
    //     const message = cardMessage.value.trim() || "N/A";

    //     // Update the summary elements
    //     document.getElementById("selectedCard").textContent = cardName;
    //     document.getElementById("selectedGiftBox").textContent = giftBoxName;
    //     document.getElementById("selectedMessage").textContent = message;

    //     // Update gifting price
    //     const giftingPrice = cardPrice + giftBoxPrice;
    //     document.getElementById("giftingPrice").textContent = `Rs.${giftingPrice.toFixed(2)}`;

    //     // Update total price
    //     const productPrice = 499; // Example base product price
    //     const shippingCharges = 50; // Example shipping price
    //     const totalPrice = productPrice + shippingCharges + giftingPrice;
    //     document.getElementById("totalPrice").textContent = `Rs.${totalPrice.toFixed(2)}`;
    // }

    // Call this function on Add To Cart button click
    // addToCartBtn.addEventListener('click', () => {
    //     if (selectedCard && selectedGiftBox) {
    //         // updateOrderSummary();
    //         giftBoxPopup.style.display = 'none'; // Close the popup
    //     } else {
    //         alert("Please select both a card and a gift box before proceeding.");
    //     }
    // });



    document.getElementById('searchButton').addEventListener('click', function () {
        const searchBox = document.getElementById('searchBox');
        if (searchBox.classList.contains('d-none')) {
            searchBox.classList.remove('d-none');
        } else {
            searchBox.classList.add('d-none');
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        // Select buttons and input
        const decreaseBtn = document.getElementById('decrease');
        const increaseBtn = document.getElementById('increase');
        const quantityInput = document.getElementById('quantity');

        // Decrease quantity
        decreaseBtn.addEventListener('click', () => {
            let currentValue = parseInt(quantityInput.value);
            if (currentValue > 1) {
                quantityInput.value = currentValue - 1;
            }
        });

        // Increase quantity
        increaseBtn.addEventListener('click', () => {
            let currentValue = parseInt(quantityInput.value);
            quantityInput.value = currentValue + 1;
        });

        // Prevent manual input below 1
        quantityInput.addEventListener('input', () => {
            if (quantityInput.value < 1) {
                quantityInput.value = 1;
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const filterSortBtn = document.getElementById("filterSortBtn");
        const filterSortPanel = document.getElementById("filterSortPanel");
        const closeFilterSort = document.getElementById("closeFilterSort");
        const overlay = document.getElementById("overlay");

        // Open sidebar
        filterSortBtn.addEventListener("click", () => {
            filterSortPanel.classList.add("open");
            overlay.classList.add("active");
        });

        // Close sidebar
        closeFilterSort.addEventListener("click", () => {
            filterSortPanel.classList.remove("open");

            overlay.classList.remove("active");
        });

        // Close when clicking outside (on overlay)
        overlay.addEventListener("click", () => {
            filterSortPanel.classList.remove("open");
            overlay.classList.remove("active");
        });
    });









});

