function showMessage(){
    alert("Welcome student!");
}
function calculateTotal(){
    let a=100;
    let b=200;
    let total=a+b;
    alert("Total Amount:"+total);
}
function validateForm(){
    let name=document.getElementById("studentName").value.trim();
    if(name===""){
        alert("please enter your name");
    }else{
        alert("Form submitted successfully!");
    }

}
