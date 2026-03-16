<section class="faqsec mt-5">

	<div class="faqtitlediv">
		- Frequently Asked Questions -
	</div>

	<div class="accordion" id="accordionExample">
		<div class="accordion-item">

			<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
				Do you ship across India?
			</button>

			<div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
				data-bs-parent="#accordionExample">
				<div class="accordion-body">
					Yes, we ship across India.

				</div>
			</div>
		</div>
		<div class="accordion-item">
			<h2 class="accordion-header" id="headingTwo">
				<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
					data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
					How long does it take to receive an order?
				</button>
			</h2>
			<div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
				data-bs-parent="#accordionExample">
				<div class="accordion-body">
					It takes anywhere between 3 days to 7 days for the order to reach our customer.

				</div>
			</div>
		</div>
		<div class="accordion-item">
			<h2 class="accordion-header" id="headingTwo">
				<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
					data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapseTwo">
					How do I track my order?
				</button>
			</h2>
			<div id="collapse3" class="accordion-collapse collapse" aria-labelledby="headingTwo"
				data-bs-parent="#accordionExample">
				<div class="accordion-body">
				You can go to profile > once you log in, you can click on order > there you will find your order status

				</div>
			</div>
		</div>
		
		<div class="accordion-item">
			<h2 class="accordion-header" id="headingTwo">
				<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
					data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapseTwo">
					What payment methods do you accept?
				</button>
			</h2>
			<div id="collapse4" class="accordion-collapse collapse" aria-labelledby="headingTwo"
				data-bs-parent="#accordionExample">
				<div class="accordion-body">
					We accept UPI, debit/credit cards, net banking, and other online payment options for a smooth checkout experience.
				</div>
			</div>
		</div>
		
		<div class="accordion-item">
			<h2 class="accordion-header" id="headingTwo">
				<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
					data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapseTwo">
					Do you offer returns or exchange?
				</button>
			</h2>
			<div id="collapse5" class="accordion-collapse collapse" aria-labelledby="headingTwo"
				data-bs-parent="#accordionExample">
				<div class="accordion-body">
					Cradial has a return and exchange policy for damaged or incorrect items.

				</div>
			</div>
		</div>
		<div class="accordion-item">
			<h2 class="accordion-header" id="headingTwo">
				<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
					data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapseTwo">
					How do I take care of my jewellery?
				</button>
			</h2>
			<div id="collapse6" class="accordion-collapse collapse" aria-labelledby="headingTwo"
				data-bs-parent="#accordionExample">
				<div class="accordion-body">
					To maintain shine and durability, avoid water, perfumes, and chemicals. Store the jewellery in a dry place when not in use.

				</div>
			</div>
		</div>
		<div class="accordion-item">
			<h2 class="accordion-header" id="headingTwo">
				<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
					data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapseTwo">
					How can I contact Cradial for queries or bulk orders?
				</button>
			</h2>
			<div id="collapse7" class="accordion-collapse collapse" aria-labelledby="headingTwo"
				data-bs-parent="#accordionExample">
				<div class="accordion-body">
					You can text us on WhatsApp or Instagram DMs for any queries, bulk orders, or customization requests.
				</div>
			</div>
		</div>
		<div class="accordion-item">
			<h2 class="accordion-header" id="headingTwo">
				<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
					data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapseTwo">
					Will the jewellery tarnish or fade over time?
				</button>
			</h2>
			<div id="collapse8" class="accordion-collapse collapse" aria-labelledby="headingTwo"
				data-bs-parent="#accordionExample">
				<div class="accordion-body">
					Cradial’s jewellery is designed with high-quality polish to prevent tarnishing, but proper care is required to maintain its shine.

				</div>
			</div>
		</div>

	</div>


</section>


<section class="signupandsave mt-5">
	<a href="{{ route('loginsignup') }}"><div class="signuptitle">
		Sign Up & Save
	</div>
	</a>
	<div class="signupicon d-flex justify-content-center pt-2 pb-2">

		<a href="https://www.instagram.com/cradial.in/?igsh=c25hOGZhcjZqaHU5#" target="_blank" class="btn-social"><img src="{{ asset('userassets/images/social/instagram.png')}}" ></a>
		<a href="https://www.youtube.com/@cradialindia2376" target="_blank" class="btn-social"><img src="{{ asset('userassets/images/social/youtube.png')}}" ></a>
		<a href="https://pin.it/3fWow3wkC" target="_blank" class="btn-social"><img src="{{ asset('userassets/images/social/pinterest.png')}}" ></a>

	</div>

	<div class="quicklinks">

		<div class="signupicon  d-flex justify-content-center">
			<a href="{{ route('aboutus')  }}" class="fmenu">About Us</a>
		</div>
		<div class="signupicon  d-flex justify-content-center">
			<a href="https://wa.me/919833684337" target="_blank" class="fmenu">Contact Us</a>
		</div>
		<div class="signupicon  d-flex justify-content-center">
			<a href="{{ route('shipping')  }}" class="fmenu">Shipping</a>
		</div>
		<div class="signupicon  d-flex justify-content-center">
			<a href="{{ route('allpolicies')  }}" class="fmenu">All Policies</a>
		</div>

	</div>

	<div class="footertext">
		<span>@2025 Cradial Products. All Rights Reserved</span>
	</div>
</section>

<!-- <div class="modal fade" id="RegularPolishModal" tabindex="-1" aria-labelledby="RegularPolishModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="RegularPolishModalLabel">Choose Options</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body ageHandlist">
               
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success cradial1buttonmain">Add to Cart</button>
            </div>
        </div>
    </div>
</div> -->



