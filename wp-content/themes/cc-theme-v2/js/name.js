async function fetchStudentName() {
    console.log('name.js initialized');
    if (!sessionStorage.getItem('studentData')) {
        console.log("session storage is empty for studentData");
        const response = await fetch(home_url + '/wp-json/myplugin/v1/localwp-endpoint');
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        const data = await response.json();
        sessionStorage.setItem('studentData', JSON.stringify(data));
        processStudentName();
    } else {
        processStudentName();
    }
}

function processStudentName() {
    const studentData = JSON.parse(sessionStorage.getItem('studentData'));
    let studentName;
    if(studentData.student_name){
         studentName = studentData.student_name;}
    else{
         studentName = studentData.teacher_name;
    }
    const button = document.getElementById('student-name');
    const img = button.querySelector('img'); // Get the image element inside the button

    // Update the text content while preserving the image
    button.innerHTML = '';
    button.appendChild(img); // Re-append the image element
    button.appendChild(document.createTextNode(studentName)); // Append the new text

    console.log('Student Name:', studentName);
}

// Call fetchStudentName when the script loads
fetchStudentName();
