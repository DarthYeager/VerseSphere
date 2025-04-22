$(document).ready(function(){
    $('.fa-bars').click(function(){
        $(this).toggleClass('fa-times');
    });
    $(window).on('scroll load', function(){
        $('.fa-bars').removeClass('fa-times');
        $('.navbars').removeClass('nav-toggle');

        if($(window).scrollTop() > 30){
            $('header').addClass('header-active');
        }
        else{
            $('header').removeClass('header-active');
        }
        $('section').each(function(){
            var top = $(window).scrollTop();
            var id = $(this).attr('id');
            var height = $(this).offset().top = 200;
            if(top >= offset + top && top < height + offset){
                $('.navbar ul li a').removeClass('active');
                $('.navbar').find('[href="#' + id + '"]').addClass('active');
            }
        });
    });
});

function redirectToLogin(event) {
    event.preventDefault();
    alert("You need to log in first!");
    window.location.href = "login.php";
}

let profile = document.querySelector('.header .flex .profile');
document.querySelector('#user-btn').onclick = () =>{
   profile.classList.toggle('active');
   searchForm.classList.remove('active');
   navbar.classList.remove('active');
}

document.addEventListener("DOMContentLoaded", () => {
    const userBtn = document.getElementById("user-btn");
    const userBox = document.querySelector(".user-box");
    if (userBtn) {
        userBtn.addEventListener("click", () => {
            userBox.classList.toggle("active");
        });
        document.addEventListener("click", (e) => {
            if (!userBox.contains(e.target) && e.target !== userBtn) {
                userBox.classList.remove("active");
            }
        });
    }
});

$(document).ready(function(){
    let fullText = "Welcome to VerseSphere, a dynamic and unified platform where creativity meets commerce and community. Our mission is to build an all-in-one ecosystem that connects passionate readers, talented bloggers, insightful educators, and digital entrepreneurs.\nAt VerseSphere, users can explore and purchase books, create and share blogs, upload educational or discussion-based videos, and engage with a like-minded community through real-time chats and reviews. Whether you're here to share knowledge, sell e-books, express opinions, or simply discover valuable content, our platform is tailored to meet your needs.\nWe also offer a Job Portal that supports career opportunities within the platform. From content moderators to support staff, we welcome dedicated individuals who wish to be part of this growing community.\nOur architecture ensures a secure and seamless experience for everyone – whether you're a casual user, a hardworking employee, or an admin managing the platform.\nDriven by creativity and collaboration, VerseSphere is not just a website – it's a digital universe for thinkers, creators, and learners to thrive.";
    let previewText = fullText.split(" ").slice(0, 20).join(" ") + "...";
    let expanded = false;
    $('#aboutText').text(previewText);
    $('#toggleButton').click(function(){
        console.log("Button clicked!");
        if(!expanded) {
            $('#aboutText').text(fullText);
            $(this).text("Show Less");
        }
        else {
            $('#aboutText').text(previewText);
            $(this).text("Learn More");
        }
        expanded = !expanded;
    });
});