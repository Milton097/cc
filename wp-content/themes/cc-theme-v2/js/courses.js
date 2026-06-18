sessionStorage.setItem("courseUrl", window.location.href);
const urlParams = new URLSearchParams(window.location.search);
console.log(urlParams);
const id = urlParams.get('id');
console.log(id);
let home_url_v2 = data.home_url;
console.log("home", home_url_v2);
let prevActivity;
let activity_status = false;
const TRACK3_MODULES = ['F3', 'CA3', 'CM3', 'CW3', 'A3'];
const isTrack3 = TRACK3_MODULES.includes(id);
var currentActivity;
var activeCurrentActivity;

// Retrieve the JSON string from session storage
var coursesLocalStorage = JSON.parse(localStorage.getItem('courseData'));
console.log(coursesLocalStorage);

if (!isTrack3) {
    // Retrieve the JSON string from session storage
    var retrievedData = sessionStorage.getItem('studentData');

    // Parse the JSON string back to an object
    var parsedData = JSON.parse(retrievedData);
    var documentData = parsedData; // Keep a reference to the document
    // Now you can use documentData variable to access and manipulate the stored data
    console.log(documentData);

    currentActivity = documentData.Modules.filter(it => it.module_code === id);

    console.log('current', currentActivity[0].total_activities);
    for (let i = 0; i < currentActivity[0].total_activities.length; i++) {
        console.log('currentActivity', currentActivity[0].total_activities[i]);
        if (currentActivity[0].total_activities[i].activity_completed === false) {
            activity_status = false;
            break;
        } else {
            activity_status = true;
        }
    }
}
console.log('act_status', activity_status);

if (activity_status == true) {
    let moduleUpdated = false;
    for (let i = 0; i < documentData.Modules.length; i++) {
        console.log(documentData.Modules[i].module_code);
        if (documentData.Modules[i].module_code == id) {
            if (!documentData.Modules[i].module_completed) {
                documentData.Modules[i].module_completed = true;
                moduleUpdated = true; // Indicate that the module was updated
                console.log('updated documentData', documentData);
            }
        }
    }

    if (moduleUpdated) {
        // Update the document field in parsedData with the modified documentData
        parsedData = documentData;
        // Store the updated parsedData object back in sessionStorage
        console.log('parsedData', parsedData);
        sessionStorage.setItem('studentData', JSON.stringify(parsedData));
        fetch(home_url_v2 + 'wp-json/myplugin/v1/localwp-endpoint', {
            method: 'POST',
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(parsedData)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            console.log("update success", parsedData);
            return response.json(); // Parse JSON only if response is ok
        })
        .catch(error => console.error('Error inserting data:', error));
    } else {
        console.log("No update needed, module was already completed.");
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
                modElement.innerHTML = 'JS';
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
                modElement.innerHTML = 'Vector Art';
                break;
            case 'CA3':
                modElement.innerHTML = 'Vector Art';
                break;
            case 'CM1':
                modElement.innerHTML = 'Pixel Pattern';
                break;
            case 'CM2':
                modElement.innerHTML = 'Seamless Pattern';
                break;
            case 'CM3':
                modElement.innerHTML = 'Generative Pattern';
                break;
            case 'A1':
                modElement.innerHTML = 'Elementary';
                break;
            case 'A2':
                modElement.innerHTML = 'Pro';
                break;
            case 'A3':
                modElement.innerHTML = 'Master';
                break;
            default:
                modElement.innerHTML = '';
        }
    }


    let filteredLessonData = coursesLocalStorage.filter(courseItems =>
        courseItems.module_code == id && courseItems.activity_type=='lesson'
    )
    


    let filteredAssessmentData = coursesLocalStorage.filter(courseItems =>
        courseItems.module_code == id && courseItems.activity_type=='assessment'
    )


    let mergedData = filteredLessonData.concat(filteredAssessmentData)
        .filter(act => !act.activity_name.toLowerCase().includes('placeholder'));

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

   
    if (isTrack3) {
        if (!parsedData || !parsedData.student_id) {
            // Teacher — synthetic all-completed data, no SQL fetch
            const track3StudentData = {
                Modules: [{
                    module_code: id,
                    total_activities: mergedData.map(act => ({
                        activity_id: String(act.activity_id),
                        activity_completed: true
                    }))
                }]
            };
            sessionStorage.setItem('track3_studentData_' + id, JSON.stringify(track3StudentData));
            renderActivities(track3StudentData.Modules);
        } else {

        async function loadTrack3Progress() {
            const response = await fetch(
                home_url_v2 + `wp-json/myplugin/v1/track3/progress?student_id=${data.student_id}&module_code=${id}`
            );
            const progress = await response.json();
            const completedIds = progress.completed_activity_ids || [];
            let track3StudentData = {
                Modules: [{
                    module_code: id,
                    total_activities: mergedData.map(act => ({
                        activity_id: String(act.activity_id),
                        activity_completed: completedIds.includes(String(act.activity_id))
                    }))
                }]
            };
            sessionStorage.setItem('track3_studentData_' + id, JSON.stringify(track3StudentData));
            renderActivities(track3StudentData.Modules);
        }

        loadTrack3Progress()
            .catch(err => console.error('Track 3 progress fetch error', err));

        }
    } else {
        renderActivities(currentActivity);
    }

    function renderActivities(resolvedActivity) {
        activeCurrentActivity = resolvedActivity;
        const track3Data = isTrack3
            ? JSON.parse(sessionStorage.getItem('track3_studentData_' + id))
            : null;

        const track3Activities = track3Data?.Modules?.[0]?.total_activities || [];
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
           
            sliderDiv(activity_type, slot_number, slideContainer, mergedData[i], i, track3Activities);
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
            sliderDiv(activity_type, slot_number, slideContainer, mergedData[j], j, track3Activities);
        }
        j++;
       
    }
    }
    window.addEventListener('track3ProgressUpdated', () => {

        if (!isTrack3) return;

        prevActivity = null;

        document.getElementById('slide_container').innerHTML = '';

        const updatedTrack3Data = JSON.parse(
            sessionStorage.getItem('track3_studentData_' + id)
        );

        if (updatedTrack3Data) {
            renderActivities(updatedTrack3Data.Modules);
        }
    });
function sliderDiv(activity_type, slot_number, slideContainer, mergedData, index, track3Activities){
  
        let id = mergedData.activity_id;
        const anchor = document.createElement('a');
        anchor.addEventListener('dragstart', (e) => e.preventDefault());
        anchor.setAttribute('draggable','false');
        anchor.href = `/${activity_type}/${id}/`;
        anchor.className = `inner ${activity_type}`;
        console.log('merg', mergedData)
        let pattern = /^[a-zA-Z\d]+\s*-\s*(lesson|lessons|assessment|assessments)\s+(\d+)$/i;
        console.log("Merged Data Activity Name:", mergedData.activity_name);
        let match = mergedData.activity_name.match(pattern) 
        let resolvedActivities = isTrack3
            ? track3Activities
            : activeCurrentActivity[0].total_activities;

        let individualActivity = resolvedActivities.filter(
            it => String(it.activity_id) === String(mergedData.activity_id)
        );
        console.log("indi", individualActivity)
        console.log("Total Activities:", resolvedActivities);
        console.log("Merged Data Activity ID:", mergedData.activity_id);
        console.log(
            resolvedActivities[index]?.activity_id == mergedData.activity_id
        )
        console.log('check', activity_type, slot_number, slideContainer, mergedData, individualActivity)

        const img = document.createElement('img');
        img.src = data.themeData + "/img/bg-img.png";

        const h1= document.createElement('h1');
        console.log('match',match[1], match[2]);
        h1.textContent = `${match[1]} ${match[2]}`;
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
