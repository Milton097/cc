    sessionStorage.setItem("courseUrl", window.location.href);
    const urlParams = new URLSearchParams(window.location.search);
    console.log(urlParams)
    const id = urlParams.get('id');
    console.log(id);
    let prevActivity;
    let activity_status = false
    // Retrieve the JSON string from session storage
    var retrievedData = sessionStorage.getItem('studentData');

    // Parse the JSON string back to an object
    var parsedData = JSON.parse(retrievedData);

    // Now you can use parsedData variable to access and manipulate the stored data
    console.log(parsedData);

    let currentActivity = parsedData.Modules.filter(it=>it.module_code === id)

    console.log('current',currentActivity[0].total_activities);
   for(let i =0; i<currentActivity[0].total_activities.length;i ++){
        console.log('drake',currentActivity[0].total_activities[i]);
        if(currentActivity[0].total_activities[i].activity_completed===false)
            {
                
                activity_status = false
                break;
            }
        else{activity_status = true;}
   }
   console.log('act', activity_status)
   if(activity_status == true){
        for(let i= 0 ; i< parsedData.Modules.length; i++){
            console.log(parsedData.Modules[i].module_code)
            if(parsedData.Modules[i].module_code==id)
                {
                    let dupe = parsedData
                    dupe.Modules[i].module_completed = true;
                    console.log('upe',dupe);
                    sessionStorage.setItem('studentData', JSON.stringify(dupe));
                }
        }
   }
    // Update the h1 element's content based on the query string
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

    let coursesLocalStorage = JSON.parse(localStorage.getItem('courseData'));

    let filteredLessonData = coursesLocalStorage.filter(courseItems =>
        courseItems.module_code == id && courseItems.activity_type=='lesson'
    )
    


    let filteredAssessmentData = coursesLocalStorage.filter(courseItems =>
        courseItems.module_code == id && courseItems.activity_type=='assessment'
    )


    let mergedData = filteredLessonData.concat(filteredAssessmentData);

    // Sort mergedData based on slot numbers
    mergedData.sort((a, b) => {
        let slotA = parseInt(a.slot_number);
        let slotB = parseInt(b.slot_number);

        // Sort based on slot numbers
        if (slotA !== slotB) {
            return slotA - slotB;
        } else {
            // If slot numbers are equal, sort based on activity_type
            if (a.activity_type === 'lesson') {
                return -1; // 'lesson' comes first
            } else if (b.activity_type === 'lesson') {
                return 1; // 'lesson' comes first
            } else {
                return 0; // Keep the order unchanged
            }
        }
    });

    console.log(mergedData);

    for(let i =0;  i<mergedData.length;i++){
        let j =i    ;
        const slideContainer = document.getElementById('slide_container')
        let activity_type = mergedData[i].activity_type;
        let slot_number = parseInt(mergedData[i].slot_number);
        if(mergedData[i].activity_type=="lesson"){
        let id = mergedData[i].activity_id;
               console.log("id",id)
        }
        if(mergedData[j].activity_type=="assessment"){
            let test_id = mergedData[j].activity_id
            console.log("mg id",test_id)
        }

        console.log("check?")
 
        if(activity_type === "lesson"  ){
            console.log("lesson");
           
            sliderDiv(activity_type, slot_number, slideContainer, mergedData[i], i);
        }
    

        if(activity_type === "assessment" ){
            console.log("trigger");
            // const anchor = document.createElement('a');
            // anchor.href = `/${activity_type}/${id}`;
            // anchor.className = 'inner assessment';

            // const img = document.createElement('img');
            // img.src = data.themeData + "/img/bg-img.png";

            // const h1= document.createElement('h1');
            // h1.textContent = `${activity_type} ${i+1}`;

            // anchor.append(img);
            // anchor.append(h1);

            // slideContainer.appendChild(anchor);
            sliderDiv(activity_type, slot_number, slideContainer, mergedData[j], j);
        }
        j++;
       
    }

function sliderDiv(activity_type, slot_number, slideContainer, mergedData, index){
  
        let id = mergedData.activity_id;
        const anchor = document.createElement('a');
        anchor.href = `/${activity_type}/${id}`;
        anchor.className = `inner ${activity_type}`;
        console.log('merg', mergedData)
        let individualActivity = currentActivity[0].total_activities.filter(it=>it.activity_id == mergedData.activity_id);
        console.log("indi", individualActivity)
        console.log(currentActivity[0].total_activities[index].activity_id === mergedData.activity_id)
        console.log('hey bestie', activity_type, slot_number, slideContainer, mergedData, individualActivity)

        const img = document.createElement('img');
        img.src = data.themeData + "/img/bg-img.png";

        const h1= document.createElement('h1');
        h1.textContent = `${mergedData.activity_name}`;
        if(individualActivity[0].activity_completed == false && slot_number!== 1)
            {
                anchor.classList.add('not-completed');
                anchor.addEventListener('click', handleCourseClick)
            }
        if(prevActivity && prevActivity[0].activity_completed == true)
            {
                anchor.classList.remove('not-completed');
                anchor.removeEventListener('click', handleCourseClick)
            }
        anchor.append(img);
        anchor.append(h1);
        console.log(prevActivity)
        slideContainer.appendChild(anchor);
        prevActivity = individualActivity
        
}

function handleCourseClick(e){
    e.preventDefault();
}
