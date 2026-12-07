//Contact Form Validation

function validateContactForm(){

    let name = document.getElementById("contactName").value;
    let email = document.getElementById("contactEmail").value;

    if( name === "" || email ===""){
        alert("plese fill in all the required fields.");
        return false;
    }
    return true;
}
    
//Appointment Form Validation

function validateAppointmentForm(){
    
    let patient = document.getElementById("patientName").value;

    if(patient === "")
    {
        alert("Please enter your name.");
        return false;
    }
    alert("Appointment request submitted!");
    return true;
}

