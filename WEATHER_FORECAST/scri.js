// --- Sign-In/Sign-Up Toggle Functionality ---
const signUpButton=document.getElementById('signUpButton');
const signInButton=document.getElementById('signInButton');
const signInForm=document.getElementById('signIn');
const signUpForm=document.getElementById('signup');

// Toggle to Sign Up form
if (signUpButton) {
    signUpButton.addEventListener('click', function(){
        signInForm.style.display="none";
        signUpForm.style.display="block";
        // Ensure modal is hidden when switching to sign up
        const forgotModal = document.getElementById('forgotPasswordModal');
        if (forgotModal) forgotModal.style.display = 'none'; 
    })
}

// Toggle to Sign In form
if (signInButton) {
    signInButton.addEventListener('click', function(){
        signInForm.style.display="block";
        signUpForm.style.display="none";
        // Ensure modal is hidden when switching to sign in
        const forgotModal = document.getElementById('forgotPasswordModal');
        if (forgotModal) forgotModal.style.display = 'none'; 
    })
}

// --- Image Carousel Functionality (5-second fade) ---
let slideIndex = 0;
showSlides();

function showSlides() {
  let i;
  let slides = document.getElementsByClassName("mySlides");
  let dots = document.getElementsByClassName("dot");
  
  if (slides.length === 0) return; // Exit if no slides are found

  // 1. Hide the currently active slide by removing the 'active' class (CSS handles the fade-out)
  for (i = 0; i < slides.length; i++) {
    slides[i].classList.remove('active');
  }
  
  // 2. Increment slide index and loop back to the first one
  slideIndex++;
  if (slideIndex > slides.length) {slideIndex = 1}    
  
  // 3. Remove 'active' class from all dots
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  
  // 4. Display the current slide and mark the current dot as active
  // By adding the 'active' class, the CSS transition takes over for the smooth fade-in.
  slides[slideIndex-1].classList.add('active');
  slides[slideIndex-1].style.display = "block"; // Keep visible for opacity transition
  
  if (dots.length > 0) {
      dots[slideIndex-1].className += " active";
  }
  
  // 5. Change image every 5 seconds (5000 milliseconds)
  setTimeout(showSlides, 5000); 
}

// --- Password Visibility Toggle Functionality (Eye Icon) ---
document.querySelectorAll('.toggle-password').forEach(icon => {
    icon.addEventListener('click', function() {
        // Get the ID of the target password input from the data-target attribute
        const targetId = this.getAttribute('data-target');
        const passwordInput = document.getElementById(targetId);

        // Toggle the type attribute
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        // Toggle the eye icon (fa-eye / fa-eye-slash)
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
});


// --- NEW: Password Recovery Modal Toggle ---
const recoverPasswordLink = document.getElementById('recoverPasswordLink');
const forgotPasswordModal = document.getElementById('forgotPasswordModal');
const closeForgotModal = document.getElementById('closeForgotModal');

if (recoverPasswordLink && forgotPasswordModal && signInForm) {
    // 1. Show the Forgot Password Modal when the link is clicked
    recoverPasswordLink.addEventListener('click', function(e) {
        e.preventDefault();
        // Hide the main sign-in form
        signInForm.style.display = 'none';
        // Show the modal
        forgotPasswordModal.style.display = 'flex';
    });

    // 2. Hide the modal when the close button is clicked
    closeForgotModal.addEventListener('click', function() {
        // Hide the modal
        forgotPasswordModal.style.display = 'none';
        // Show the main sign-in form again
        signInForm.style.display = 'block';
    });
}