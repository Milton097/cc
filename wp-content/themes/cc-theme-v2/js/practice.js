sessionStorage.setItem("courseUrl", window.location.href);
const urlParams = new URLSearchParams(window.location.search);
console.log(urlParams)
const id = 'F1';
console.log(id);
 
 // Retrieve the JSON string from session storage
 var retrievedData = localStorage.getItem('practiceData');

 // Parse the JSON string back to an object
 var parsedData = JSON.parse(retrievedData);

 // Now you can use parsedData variable to access and manipulate the stored data
 console.log(parsedData);

 let coursesLocalStorage = JSON.parse(localStorage.getItem('courseData'));
 let studentDataPractice = JSON.parse(sessionStorage.getItem('studentData'));
 studentDataPractice = studentDataPractice;
 let container = document.getElementById("navContainer");


 for ( let i = 0 ; i < studentDataPractice.Modules.length; i++){
    console.log(studentDataPractice.Modules[i]);
    // if(studentDataPractice.Modules[i].module_completed === true){
    if(i===0){
        var button = document.createElement("button");
        // Set the class for the button
        if(i===0)
            button.className = "btn1";
        else
            button.className = "btn2";

        // Create a new anchor element
        var anchor = document.createElement("a");
        
        anchor.textContent = studentDataPractice.Modules[i].module_name;

        button.appendChild(anchor);

        // Append the button element to the container
        container.appendChild(button);

        button.addEventListener("click", function () {
            // Set the class of the clicked button to btn1
            this.className = "btn1";
            // Iterate over all buttons and set their class to btn2 except the clicked one
            var buttons = document.querySelectorAll("#navContainer button");
            buttons.forEach(function (btn) {
                if (btn !== this) {
                    btn.className = "btn2";

                }
            }, this);

            let btnVal =  this.textContent.trim()
            console.log(btnVal)
            let code = studentDataPractice.Modules.filter(it=>it.module_name === btnVal)
            console.log('code',code[0].module_code);
            practiceFilterFunction(code[0].module_code);
        });
    }

    else if((i > 0 && studentDataPractice.Modules[i].module_completed === true)||(i>0 && studentDataPractice.Modules[i].module_completed === false && studentDataPractice.Modules[i-1].module_completed === true ) ){
        var button = document.createElement("button");
        // Set the class for the button
        if(i===0)
            button.className = "btn1";
        else
            button.className = "btn2";

        // Create a new anchor element
        var anchor = document.createElement("a");
        
        anchor.textContent = studentDataPractice.Modules[i].module_name;

        button.appendChild(anchor);

        // Append the button element to the container
        container.appendChild(button);

        button.addEventListener("click", function () {
            // Set the class of the clicked button to btn1
            this.className = "btn1";
            // Iterate over all buttons and set their class to btn2 except the clicked one
            var buttons = document.querySelectorAll("#navContainer button");
            buttons.forEach(function (btn) {
                if (btn !== this) {
                    btn.className = "btn2";

                }
            }, this);

            let btnVal =  this.textContent.trim()
            console.log(btnVal)
            let code = studentDataPractice.Modules.filter(it=>it.module_name === btnVal)
            console.log('code',code[0].module_code);
            practiceFilterFunction(code[0].module_code);
        });
    }
}

 function practiceFilterFunction(id){
    let slideContainer= document.getElementById('slide_container');
    slideContainer.innerHTML = ''
    let filteredStudentData = studentDataPractice.Modules.filter(st=>st.module_code === id);
    console.log('filter', filteredStudentData)
    let lego = []
    
    let finalArray = parsedData.flatMap(data => {
        return filteredStudentData[0].total_activities.filter(activity => activity.activity_id === data.activity_id);
    });


    let finalParsedArray = finalArray.flatMap(data =>{
        return parsedData.filter(it=>it.activity_id === data.activity_id)
    })
    console.log(finalArray)
    console.log(finalParsedArray)
    const modElement = document.getElementById('mod');

    if (modElement) {
        switch (id) {
            case 'F1':
                modElement.innerHTML = 'HTML &amp; CSS';
                break;
            case 'F2':
                modElement.innerHTML = 'Web Animation';
                break;
            case 'F3':
                modElement.innerHTML = 'SVG';
                break;
            case 'CW1':
                modElement.innerHTML = 'User Interface';
                break;
            case 'CW2':
                modElement.innerHTML = "Landing Page";
                break;
            case 'CW3':
                modElement.innerHTML = "Animated Poster";
                break;
            case 'CA1':
                modElement.innerHTML = 'Image Art';
                break;
            case 'CA2':
                modElement.innerHTML = 'Parallax Art';
                break;
            case 'CA3':
                modElement.innerHTML = 'Vector Art';
                break;
            case 'CM1':
                modElement.innerHTML = 'Pixel Pattern';
                break;
            case 'CM2':
                modElement.innerHTML = 'Generative Pattern';
                break;
            case 'CM3':
                modElement.innerHTML = 'Generative Pattern';
                break;
            case 'A1':
                modElement.innerHTML = 'Elementary';
                break;
            case 'A2':
                modElement.innerHTML = 'Apprentice';
                break;
            case 'A3':
                modElement.innerHTML = 'Pro';
                break;
            default:
                modElement.innerHTML = '';
        }
    }

    for(let i = 0 ; i < finalArray.length ; i++){

    
        let act_id = finalParsedArray[i].practice_id;
        const anchor = document.createElement('a');
        anchor.addEventListener('dragstart', (e) => e.preventDefault());
        anchor.setAttribute('draggable','false');
        anchor.href = `/practice/${act_id}/`;
        anchor.className = `inner`
        let img = document.createElement('img');
        img.src = data.themeData + "/img/bg-img.png";

        const h1= document.createElement('h1');
        h1.textContent = `practice ${i+1}`;
        if(finalArray[i].activity_completed == false){
            anchor.classList.add('not-completed');
            anchor.addEventListener('click', handleCourseClick)
        }
        else{
            anchor.classList.remove('not-completed');
        }

        anchor.append(img);
        anchor.append(h1);
        slideContainer.appendChild(anchor);
    }
 }

 practiceFilterFunction(id)
 
function handleCourseClick(e){
    e.preventDefault();
}
