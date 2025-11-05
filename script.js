const form = document.querySelector('form'),
      statusTxt = form.querySelector('.button-area span');

form.onsubmit = (e) => {
    e.preventDefault();
    statusTxt.style.display = "block";
    statusTxt.style.color = "#333";
    statusTxt.innerText = "Sending your message...";

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "message.php", true);
    xhr.onload = () => {
        if(xhr.readyState === 4 && xhr.status === 200) {
            let response = xhr.response;
            statusTxt.innerText = response;

            if(response.toLowerCase().includes("success") || response.toLowerCase().includes("sent")) {
                let formData = form.querySelectorAll("input, textarea");
                formData.forEach((element) => {
                    element.value = "";
                });
                setTimeout(() => {
                    statusTxt.style.display = "none";
                }, 5000);
            } else {
                statusTxt.style.color = "red";
            }
        }
    };

    xhr.onerror = () => {
        statusTxt.style.color = "red";
        statusTxt.innerText = "Failed to send request. Please try again.";
    };

    let formData = new FormData(form);
    xhr.send(formData);
}
