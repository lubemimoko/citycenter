const serverUrl = "http://127.0.0.1:8000/"
const company = "City Center Restaurant"
const msg = {
    "newsletter":"You Just Subscribed To Our NewsLetter",
    "booking": "Your Booking Request Has Been Received. Someone Will Contact You Shortly.",
    "contact": "We Will Contact You Shortly. Thank You Reaching Out"
}

async function submitStudent(event, formId='form1', type="newsletter" ) {
    event.preventDefault();   

    if (!document.getElementById(formId).checkValidity()) {
        swal({icon: 'warning', title: 'Warning', text:"Please Fill All Required Fields"}) 
        document.getElementById("submitMessage").innerText=""
        return false; // Prevent form submission
    } 
    var formData = $("#"+formId).serialize(); 

    let submitBtn = "submitBtn2"
    if(type!= "newsletter")submitBtn="submitBtn"
    document.getElementById(submitBtn).style.display.opacity = "0.5"
    document.getElementById(submitBtn).setAttribute("disabled", "disabled")

    const submitMessage = document.getElementById("submitMessage")
    if(submitMessage)submitMessage.style.backgroundColor = "#38a4ff"
    if(submitMessage)submitMessage.style.color = "white"
    if(submitMessage)submitMessage.innerText = "Submitting Record."
    
    try {  
        const route = serverUrl+'mail2?'+formData+"&type="+type+"&company="+company+"&a=1"
        console.log(route)
        const res = await fetch(route, {
            method: 'GET'
        });

        const response = await res.json();  
        if (response.status == 200 ) { 
            fetch(serverUrl+'request', {method: 'GET' });
            try{
                swal(msg[type] ?? "Sent Successfully") 
            }catch(err){
                //if no sweet alert, then use the default browser alert
                alert(msg[type] ?? "Sent Successfully") 
            }
            
            $('#'+formId+' :input').val('');
        } else {
            console.error('Form data upload failed.');
            try{
                swal({icon: 'error', title: 'Error', text:response}) 
            }catch(err){
                //if no sweet alert, then use the default browser alert
                alert(response) 
            }
        }        
    }catch (error) {
        console.error('An error occurred while uploading form data:', error);
        try{
            swal({icon: 'error', title: 'Error', text:"An Error Occured. Please check Your Network"}) 
        }catch(err){
            //if no sweet alert, then use the default browser alert
            alert("An Error Occured. Please check Your Network") 
        }
    }
    document.getElementById(submitBtn).style.display.opacity = "1"
    document.getElementById(submitBtn).removeAttribute("disabled", "disabled") 
    if(submitMessage)submitMessage.innerText = ""
}
 
