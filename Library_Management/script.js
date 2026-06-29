let form = document.getElementById("bookForm");

let title = document.getElementById("title");
let author = document.getElementById("author");
let isbn = document.getElementById("isbn");
let price = document.getElementById("price");
let category = document.getElementById("category");
let publicationYear = document.getElementById("publication_year");

function validateForm()
{
    let valid = true;

    document.querySelectorAll(".error").forEach(function(item){
        item.innerHTML = "";
    });

    let letterPattern = /^[A-Za-z ]+$/;

    if(title.value.trim() == "")
    {
        valid = false;
        document.getElementById("titleError").innerHTML = "Book title required";
    }
    else if(!letterPattern.test(title.value))
    {
        valid = false;
        document.getElementById("titleError").innerHTML = "Only letters and spaces allowed";
    }

    if(author.value.trim() == "")
    {
        valid = false;
        document.getElementById("authorError").innerHTML = "Author name required";
    }
    else if(!letterPattern.test(author.value))
    {
        valid = false;
        document.getElementById("authorError").innerHTML = "Only letters and spaces allowed";
    }

    let isbnPattern = /^\d{13}$/;

    if(!isbnPattern.test(isbn.value))
    {
        valid = false;
        document.getElementById("isbnError").innerHTML = "ISBN must be exactly 13 digits";
    }

    if(price.value == "")
    {
        valid = false;
        document.getElementById("priceError").innerHTML = "Price required";
    }
    else if(price.value <= 100)
    {
        valid = false;
        document.getElementById("priceError").innerHTML = "Price must be greater than 100";
    }

   

    let currentYear = new Date().getFullYear();

    if(publicationYear.value == "")
    {
        valid = false;
        document.getElementById("yearError").innerHTML = "Publication year required";
    }
    else if(publicationYear.value < 2000 || publicationYear.value > currentYear)
    {
        valid = false;
        document.getElementById("yearError").innerHTML = "Year must be between 2000 and current year";
    }

    return valid;
}

title.addEventListener("input", validateForm);
author.addEventListener("input", validateForm);
isbn.addEventListener("input", validateForm);
price.addEventListener("input", validateForm);
category.addEventListener("change", validateForm);
publicationYear.addEventListener("input", validateForm);

form.addEventListener("submit", function(e){

    if(!validateForm())
    {
        e.preventDefault();
    }

});