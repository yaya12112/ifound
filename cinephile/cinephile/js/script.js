const nav = document.getElementById("navbar");

window.addEventListener("scroll", () => {
    if(window.scrollY > 40){
        nav.classList.remove("navbar-not-scrolled");
        nav.classList.add("navbar-scrolled");
        console.log("test");
    }
    else{
        nav.classList.add("navbar-not-scrolled");
        nav.classList.remove("navbar-scrolled");
    }
});