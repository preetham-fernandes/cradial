<!-- Load jQuery first -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" 
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" 
        crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Load jQuery UI (for drag-and-drop) -->
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<!-- Load Owl Carousel (if used) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" 
        integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" 
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- Load Bootstrap (Popper first, then Bootstrap) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

<!-- Custom Script (Ensure this is loaded last) -->
<script src="{{ asset('userassets/js/custom.js') }}"></script>

<script>
    $(document).ready(function () {


        
    if (window.innerWidth >= 768) {
       
        $('.pcnavview').removeClass('d-none');
    }




        $('#searchResults').hide(); // Hide results initially

        function performSearch() {
            let query = $('#searchInput').val().trim(); // Get input value
            console.log(query);
            if (query != "") { 
                
                // Ensure input is not empty
                $('#searchResults').show(); // Show results section
                $.ajax({
                    url: "{{ route('search') }}", // Laravel route
                    method: "GET",
                    data: { query: query },
                    success: function (response) {
                        $('#searchResults').html(response);
                    },
                    error: function (xhr) {
                        console.log(xhr.responseText);
                    }
                });
            } else {
                $('#searchResults').hide(); // Hide results if input is empty
            }
        }
        $('.btn-closeicon').on('click', function () {
            $('#searchInput').val('');           // Clear the input field
            
        });

        // Trigger search on button click
        $('.searchsubmit').on('click', function (e) {
            // e.preventDefault();

           
            performSearch();
        });

        // Trigger search on Enter key press inside input field
        $('#searchInput').on('input', function () {
    performSearch();
});

        // Hide search results when input is empty
        $('#searchInput').on('input', function () {
            if ($(this).val().trim() === "") {
                $('#searchResults').hide();
            }
        });

        $(document).on('click', function (e) {
            if (!$(e.target).closest("#searchResults").length) {
                $('#searchResults').hide();
                
            }

        });
    });



</script>
    
@if(session('success'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            icon: 'success',
            title: '{{ session('success') }}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });
    });
</script>
@endif
@if(session('error'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            icon: 'error',
            title: '{{ session('error') }}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });
    });




    
</script>
@endif

