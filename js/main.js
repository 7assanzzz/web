let endDate = new Date("August 20, 2025 23:59:59").getTime();


let timer = setInterval(function() {
    // الوقت الحالي
    let now = new Date().getTime();

    // الفرق بين الوقت الحالي ووقت النهاية
    let distance = endDate - now;

let days = Math.floor(distance / (1000 * 60 * 60 * 24));
    let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    let seconds = Math.floor((distance % (1000 * 60)) / 1000);
 document.getElementById("timer").innerHTML =
        "Day "+ days +" "+"Hours "  + hours +" "+"Minuts "  + minutes+"Seconds "  + seconds;

    // لو الوقت خلص
    if (distance < 0) {
        clearInterval(timer);
        document.getElementById("timer").innerHTML = "done";
    }
}, 1000);

let win=document.querySelector("#win");
let winner=document.querySelector("#done");

win.addEventListener("click",function()
{
    // alert("ssc");
winner.style.display = 'block';
}
);
