
let corr_quantity = document.getElementById("corquantity");
let corr_length = document.getElementById("boxlength");
let corr_width = document.getElementById("boxwidth");
let corr_height = document.getElementById("boxheight");
let dup_size = document.getElementById("duplexSize");
let dup_quantity = document.getElementById("dupquantity");
let total = document.getElementById("price");
let priceDOB = document.getElementById("priceInput");
console.log(corr_quantity, corr_length, corr_width, corr_height
    , dup_size, dup_quantity, total, priceDOB);
function get_Total() {
    let corr_price = (+corr_quantity.value * (+corr_length.value * +corr_width.value * +corr_height.value * 0.005));
    let dup_price = (+dup_size.value * 0.02) * +dup_quantity.value;
    let result = dup_price + corr_price;

    let error = document.getElementById("sizeError");
    let error1 = document.getElementById("sizeError1");
    let error2 = document.getElementById("sizeError2");
    let value = Number(dup_size.value);
    let valueCorr = Number(corr_quantity.value);
    let valueDup = Number(dup_quantity.value);

    if (value !== 0 && (value < 100 || value > 350)) {
        error.style.display = 'block';
        total.innerHTML = `Estimated Price: Invalid size`;
        total.style.color = 'red';
        return;
    } else {
        error.style.display = 'none';
    }

    if ((valueCorr !== 0 && valueCorr < 100)) {
        error1.style.display = 'block';
        total.innerHTML = `Estimated Price: Invalid Quantity`;
        total.style.color = 'red';
        return;
    } else {
        error1.style.display = 'none';
    }
    if ((valueDup !== 0 && valueDup < 100)) {
        error2.style.display = 'block';
        total.innerHTML = `Estimated Price: Invalid Quantity`;
        total.style.color = 'red';
        return;
    } else {
        error2.style.display = 'none';
    }


    if (result <= 0) {
        total.innerHTML = `Estimated Price: JD 0`;
        total.style.color = 'red';
        priceDOB.value = 0;
    } else {
        total.innerHTML = `Estimated Price: JD ${result.toFixed(2)}`;
        total.style.color = 'green';
        priceDOB.value = result.toFixed(2);
    }
}
corr_quantity.addEventListener('keyup', get_Total);
corr_length.addEventListener('keyup', get_Total);
corr_width.addEventListener('keyup', get_Total);
corr_height.addEventListener('keyup', get_Total);
dup_size.addEventListener('keyup', get_Total);
dup_quantity.addEventListener('keyup', get_Total);




// corrugated design
const corr_printingStyleCon = document.getElementById("printingStyle1");
const corr_colorInputCon = document.getElementById("colorInput1");
const corr_fileInputCon = document.getElementById("fileInput1");

corr_printingStyleCon.addEventListener("change", function () {


    corr_colorInputCon.style.display = "none";
    corr_fileInputCon.style.display = "none";

    if (this.value === "color1") {
        corr_colorInputCon.style.display = "block";
    }
    else if (this.value === "custom1") {
        corr_fileInputCon.style.display = "block";
    }

});

// duplex select
const dup_printingStyleCon2 = document.getElementById("printingStyle2");
const dup_colorInputCon2 = document.getElementById("colorInput2");
const dup_fileInputCon2 = document.getElementById("fileInput2");
dup_printingStyleCon2.addEventListener("change", function () {


    dup_colorInputCon2.style.display = "none";
    dup_fileInputCon2.style.display = "none";

    if (this.value === "color") {
        dup_colorInputCon2.style.display = "block";
    }
    else if (this.value === "custom") {
        dup_fileInputCon2.style.display = "block";
    }

});

function toggleMenu() {
    const nav = document.getElementById('navLinks');
    nav.classList.toggle('show');
    const cart = document.getElementById('cartDes');
    cart.style.display = 'none';
}



window.addEventListener('load', get_Total);


