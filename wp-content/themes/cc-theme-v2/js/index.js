const home_url = site_url.home_url;
const user_role = site_url.user_role;
console.log('home', home_url);
console.log('user role', user_role);
const storageVersion = '1.0.38';  // Increment this version on major updates

function initializeLocalStorage() {
    const isInitialized = localStorage.getItem('isInitialized');
    if (!isInitialized) {
        console.log("First-time user detected, clearing localStorage");
        localStorage.clear();
        localStorage.setItem('storageVersion', storageVersion);
        localStorage.setItem('isInitialized', 'true');
    }
}


function clearLocalStorage() {
    const currentVersion = localStorage.getItem('storageVersion');
    if (currentVersion !== storageVersion) {
        console.log("clearing local storage")
        localStorage.clear();
        localStorage.setItem('storageVersion', storageVersion);
    }
}

// Asynchronous function to fetch data
async function fetchData(url, storageKey) {
    if (!localStorage.getItem(storageKey)) {
        console.log(`local storage is empty for ${storageKey}`);
        const response = await fetch(url);
        if (!response.ok) {
            throw new Error(`response was not ok for ${storageKey}`);
        }
        const data = await response.json();
        localStorage.setItem(storageKey, JSON.stringify(data));
    } else {
        console.log(JSON.parse(localStorage.getItem(storageKey)));
    }
}

// Asynchronous function to fetch student data
async function fetchStudentData() {
    if (!sessionStorage.getItem('studentData')) {
        if(user_role==='student'){
            console.log("session storage is empty for studentData");
            console.log("user role", user_role);
            const response = await fetch(home_url + 'wp-json/myplugin/v1/localwp-endpoint');
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            const data = await response.json();
            sessionStorage.setItem('studentData', JSON.stringify(data));
            processStudentData();
        }
        else{
            let jsonData = {"_id":"66767ee9ad971e6e12d71b08","teacher_name":"mentor","teacher_id":29,"Modules":[{"module_id":27,"module_name":"Html & Css","module_code":"F1","module_completed":true,"total_activities":[{"activity_id":"45","activity_type":"lesson","activity_name":"F1 - Lesson 1","module_id":"27","module_code":"F1","activity_slot":"1","activity_completed":true},{"activity_id":"142","activity_type":"assessment","activity_name":"HC - Assessment 1","module_id":"27","module_code":"F1","activity_slot":"2","activity_completed":true},{"activity_id":"48","activity_type":"lesson","activity_name":"F1 - Lesson 2","module_id":"27","module_code":"F1","activity_slot":"3","activity_completed":true},{"activity_id":"145","activity_type":"assessment","activity_name":"HC - Assessment 2","module_id":"27","module_code":"F1","activity_slot":"4","activity_completed":true},{"activity_id":"229","activity_type":"lesson","activity_name":"F1 - Lesson 3","module_id":"27","module_code":"F1","activity_slot":"5","activity_completed":true},{"activity_id":"148","activity_type":"assessment","activity_name":"HC - Assessment 3","module_id":"27","module_code":"F1","activity_slot":"6","activity_completed":true},{"activity_id":"237","activity_type":"lesson","activity_name":"F1 - Lesson 4","module_id":"27","module_code":"F1","activity_slot":"7","activity_completed":true},{"activity_id":"149","activity_type":"assessment","activity_name":"HC - Assessment 4","module_id":"27","module_code":"F1","activity_slot":"8","activity_completed":true},{"activity_id":"241","activity_type":"lesson","activity_name":"F1 - Lesson 5","module_id":"27","module_code":"F1","activity_slot":"9","activity_completed":true},{"activity_id":"151","activity_type":"assessment","activity_name":"HC - Assessment 5","module_id":"27","module_code":"F1","activity_slot":"10","activity_completed":true},{"activity_id":"370","activity_type":"lesson","activity_name":"F1 - Lesson 6","module_id":"27","module_code":"F1","activity_slot":"11","activity_completed":true},{"activity_id":"380","activity_type":"assessment","activity_name":"HC - Assessment 6","module_id":"27","module_code":"F1","activity_slot":"12","activity_completed":true},{"activity_id":"373","activity_type":"lesson","activity_name":"F1 - Lesson 7","module_id":"27","module_code":"F1","activity_slot":"13","activity_completed":true},{"activity_id":"383","activity_type":"assessment","activity_name":"HC - Assessment 7","module_id":"27","module_code":"F1","activity_slot":"14","activity_completed":true},{"activity_id":"376","activity_type":"lesson","activity_name":"F1 - Lesson 8","module_id":"27","module_code":"F1","activity_slot":"15","activity_completed":true},{"activity_id":"384","activity_type":"assessment","activity_name":"HC - Assessment 8","module_id":"27","module_code":"F1","activity_slot":"16","activity_completed":true},{"activity_id":"377","activity_type":"lesson","activity_name":"F1 - Lesson 9","module_id":"27","module_code":"F1","activity_slot":"17","activity_completed":true},{"activity_id":"385","activity_type":"assessment","activity_name":"HC - Assessment 9","module_id":"27","module_code":"F1","activity_slot":"18","activity_completed":true},{"activity_id":"378","activity_type":"lesson","activity_name":"F1 - Lesson 10","module_id":"27","module_code":"F1","activity_slot":"19","activity_completed":true},{"activity_id":"386","activity_type":"assessment","activity_name":"HC - Assessment 10","module_id":"27","module_code":"F1","activity_slot":"20","activity_completed":true},{"activity_id":"388","activity_type":"lesson","activity_name":"F1 - Lesson 11","module_id":"27","module_code":"F1","activity_slot":"21","activity_completed":true},{"activity_id":"387","activity_type":"assessment","activity_name":"HC - Assessment 11","module_id":"27","module_code":"F1","activity_slot":"22","activity_completed":true},{"activity_id":"389","activity_type":"lesson","activity_name":"F1 - Lesson 12","module_id":"27","module_code":"F1","activity_slot":"23","activity_completed":true},{"activity_id":"467","activity_type":"assessment","activity_name":"HC - Assessment 12","module_id":"27","module_code":"F1","activity_slot":"24","activity_completed":true},{"activity_id":"390","activity_type":"lesson","activity_name":"F1 - Lesson 13","module_id":"27","module_code":"F1","activity_slot":"25","activity_completed":true},{"activity_id":"476","activity_type":"assessment","activity_name":"HC - Assessment 13","module_id":"27","module_code":"F1","activity_slot":"26","activity_completed":true},{"activity_id":"391","activity_type":"lesson","activity_name":"F1 - Lesson 14","module_id":"27","module_code":"F1","activity_slot":"27","activity_completed":true},{"activity_id":"477","activity_type":"assessment","activity_name":"HC - Assessment 14","module_id":"27","module_code":"F1","activity_slot":"28","activity_completed":true},{"activity_id":"392","activity_type":"lesson","activity_name":"F1 - Lesson 15","module_id":"27","module_code":"F1","activity_slot":"29","activity_completed":true},{"activity_id":"478","activity_type":"assessment","activity_name":"HC - Assessment 15","module_id":"27","module_code":"F1","activity_slot":"30","activity_completed":true}]},
            {"module_id":28,"module_name":"Image Art","module_code":"CA1","module_completed":true,"total_activities":[{"activity_id":"530","activity_type":"lesson","activity_name":"CA1 - lesson 1","module_id":"28","module_code":"CA1","activity_slot":"1","activity_completed":true},{"activity_id":"531","activity_type":"lesson","activity_name":"CA1 - lesson 2","module_id":"28","module_code":"CA1","activity_slot":"2","activity_completed":true},{"activity_id":"524","activity_type":"assessment","activity_name":"IA - Assessment 1","module_id":"28","module_code":"CA1","activity_slot":"3","activity_completed":true},{"activity_id":"532","activity_type":"lesson","activity_name":"CA1 - lesson 3","module_id":"28","module_code":"CA1","activity_slot":"4","activity_completed":true},{"activity_id":"533","activity_type":"lesson","activity_name":"CA1 - lesson 4","module_id":"28","module_code":"CA1","activity_slot":"5","activity_completed":true},{"activity_id":"525","activity_type":"assessment","activity_name":"IA - Assessment 2","module_id":"28","module_code":"CA1","activity_slot":"6","activity_completed":true},{"activity_id":"534","activity_type":"lesson","activity_name":"CA1 - lesson 5","module_id":"28","module_code":"CA1","activity_slot":"7","activity_completed":true},{"activity_id":"535","activity_type":"lesson","activity_name":"CA1 - lesson 6","module_id":"28","module_code":"CA1","activity_slot":"8","activity_completed":true},{"activity_id":"526","activity_type":"assessment","activity_name":"IA - Assessment 3","module_id":"28","module_code":"CA1","activity_slot":"9","activity_completed":true},{"activity_id":"536","activity_type":"lesson","activity_name":"CA1 - lesson 7","module_id":"28","module_code":"CA1","activity_slot":"10","activity_completed":true},{"activity_id":"537","activity_type":"lesson","activity_name":"CA1 - lesson 8","module_id":"28","module_code":"CA1","activity_slot":"11","activity_completed":true},{"activity_id":"527","activity_type":"assessment","activity_name":"IA - Assessment 4","module_id":"28","module_code":"CA1","activity_slot":"12","activity_completed":true},{"activity_id":"538","activity_type":"lesson","activity_name":"CA1 - lesson 9","module_id":"28","module_code":"CA1","activity_slot":"13","activity_completed":true},{"activity_id":"539","activity_type":"lesson","activity_name":"CA1 - lesson 10","module_id":"28","module_code":"CA1","activity_slot":"14","activity_completed":true},{"activity_id":"528","activity_type":"assessment","activity_name":"IA - Assessment 5","module_id":"28","module_code":"CA1","activity_slot":"15","activity_completed":true}]},
            {"module_id":30,"module_name":"Pixel Patterns","module_code":"CM1","module_completed":true,"total_activities":[{"activity_id":"721","activity_type":"lesson","activity_name":"CM1 - lesson 1","activity_slot":"1","activity_completed":true},{"activity_id":"724","activity_type":"lesson","activity_name":"CM1 - lesson 2","activity_slot":"2","activity_completed":true},{"activity_id":"735","activity_type":"assessment","activity_name":"CM1 - Assessment 1","activity_slot":"3","activity_completed":true},{"activity_id":"725","activity_type":"lesson","activity_name":"CM1 - lesson 3","activity_slot":"4","activity_completed":true},{"activity_id":"727","activity_type":"lesson","activity_name":"CM1 - lesson 4","activity_slot":"5","activity_completed":true},{"activity_id":"736","activity_type":"assessment","activity_name":"CM1 - Assessment 2","activity_slot":"6","activity_completed":true},{"activity_id":"728","activity_type":"lesson","activity_name":"CM1 - lesson 5","activity_slot":"7","activity_completed":true},{"activity_id":"730","activity_type":"lesson","activity_name":"CM1 - lesson 6","activity_slot":"8","activity_completed":true},{"activity_id":"737","activity_type":"assessment","activity_name":"CM1 - Assessment 3","activity_slot":"9","activity_completed":true},{"activity_id":"731","activity_type":"lesson","activity_name":"CM1 - lesson 7","activity_slot":"10","activity_completed":true},{"activity_id":"732","activity_type":"lesson","activity_name":"CM1 - lesson 8","activity_slot":"11","activity_completed":true},{"activity_id":"738","activity_type":"assessment","activity_name":"CM1 - Assessment 4","activity_slot":"12","activity_completed":true},{"activity_id":"733","activity_type":"lesson","activity_name":"CM1 - lesson 9","activity_slot":"13","activity_completed":true},{"activity_id":"734","activity_type":"lesson","activity_name":"CM1 - lesson 10","activity_slot":"14","activity_completed":true},{"activity_id":"739","activity_type":"assessment","activity_name":"CM1 - Assessment 5","activity_slot":"15","activity_completed":true}]},
            {"module_id":31,"module_name":"User Interface","module_code":"CW1","module_completed":true,"total_activities":[{"activity_id":"830","activity_type":"lesson","activity_name":"CW1 - lesson 1","activity_slot":"1","activity_completed":true},{"activity_id":"831","activity_type":"lesson","activity_name":"CW1 - lesson 2","activity_slot":"2","activity_completed":true},{"activity_id":"840","activity_type":"assessment","activity_name":"CW1 - Assessment 1","activity_slot":"3","activity_completed":true},{"activity_id":"832","activity_type":"lesson","activity_name":"CW1 - lesson 3","activity_slot":"4","activity_completed":true},{"activity_id":"833","activity_type":"lesson","activity_name":"CW1 - lesson 4","activity_slot":"5","activity_completed":true},{"activity_id":"841","activity_type":"assessment","activity_name":"CW1 - Assessment 2","activity_slot":"6","activity_completed":true},{"activity_id":"834","activity_type":"lesson","activity_name":"CW1 - lesson 5","activity_slot":"7","activity_completed":true},{"activity_id":"835","activity_type":"lesson","activity_name":"CW1 - lesson 6","activity_slot":"8","activity_completed":true},{"activity_id":"842","activity_type":"assessment","activity_name":"CW1 - Assessment 3","activity_slot":"9","activity_completed":true},{"activity_id":"836","activity_type":"lesson","activity_name":"CW1 - lesson 7","activity_slot":"10","activity_completed":true},{"activity_id":"837","activity_type":"lesson","activity_name":"CW1 - lesson 8","activity_slot":"11","activity_completed":true},{"activity_id":"843","activity_type":"assessment","activity_name":"CW1 - Assessment 4","activity_slot":"12","activity_completed":true},{"activity_id":"838","activity_type":"lesson","activity_name":"CW1 - lesson 9","activity_slot":"13","activity_completed":true},{"activity_id":"839","activity_type":"lesson","activity_name":"CW1 - lesson 10","activity_slot":"14","activity_completed":true},{"activity_id":"845","activity_type":"assessment","activity_name":"CW1 - Assessment 5","activity_slot":"15","activity_completed":true}]},            
            {"module_code": "A1", "module_completed": true, "module_id": 32, "module_name": "Elementary", "total_activities": [{"activity_id": "977", "activity_name": "AE - Lesson 1", "activity_slot": "1", "activity_completed": true, "activity_type": "lesson"}, {"activity_id": "978", "activity_name": "AE - Lesson 2", "activity_slot": "2", "activity_completed": true, "activity_type": "lesson"}, {"activity_id": "982", "activity_name": "AE - Assessment 1", "activity_slot": "3", "activity_completed": true, "activity_type": "assessment"}, {"activity_id": "979", "activity_name": "AE - Lesson 3", "activity_slot": "4", "activity_completed": true, "activity_type": "lesson"}, {"activity_id": "980", "activity_name": "AE - Lesson 4", "activity_slot": "5", "activity_completed": true, "activity_type": "lesson"}, {"activity_id": "983", "activity_name": "AE - Assessment 2", "activity_slot": "6", "activity_completed": true, "activity_type": "assessment"}, {"activity_id": "981", "activity_name": "AE - Lesson 5", "activity_slot": "7", "activity_completed": true, "activity_type": "lesson"}, {"activity_id": "984", "activity_name": "AE - Assessment 3", "activity_slot": "8", "activity_completed": true, "activity_type": "assessment"}]},
            {"module_id":33,"module_name":"Web Animation","module_code":"F2","module_completed":true,"total_activities":[{"activity_id":"1270","activity_name":"F2 - Lesson 1","activity_slot":"1","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1285","activity_name":"F2- Assessment 1","activity_slot":"2","activity_completed":true,"activity_type":"assessment"},{"activity_id":"1271","activity_name":"F2 - Lesson 2","activity_slot":"3","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1286","activity_name":"F2- Assessment 2","activity_slot":"4","activity_completed":true,"activity_type":"assessment"},{"activity_id":"1272","activity_name":"F2 - Lesson 3","activity_slot":"5","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1287","activity_name":"F2- Assessment 3","activity_slot":"6","activity_completed":true,"activity_type":"assessment"},{"activity_id":"1273","activity_name":"F2 - Lesson 4","activity_slot":"7","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1288","activity_name":"F2- Assessment 4","activity_slot":"8","activity_completed":true,"activity_type":"assessment"},{"activity_id":"1274","activity_name":"F2 - Lesson 5","activity_slot":"9","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1289","activity_name":"F2- Assessment 5","activity_slot":"10","activity_completed":true,"activity_type":"assessment"},{"activity_id":"1275","activity_name":"F2 - Lesson 6","activity_slot":"11","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1290","activity_name":"F2- Assessment 6","activity_slot":"12","activity_completed":true,"activity_type":"assessment"},{"activity_id":"1276","activity_name":"F2 - Lesson 7","activity_slot":"13","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1291","activity_name":"F2- Assessment 7","activity_slot":"14","activity_completed":true,"activity_type":"assessment"},{"activity_id":"1277","activity_name":"F2 - Lesson 8","activity_slot":"15","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1292","activity_name":"F2- Assessment 8","activity_slot":"16","activity_completed":true,"activity_type":"assessment"},{"activity_id":"1278","activity_name":"F2 - Lesson 9","activity_slot":"17","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1293","activity_name":"F2- Assessment 9","activity_slot":"18","activity_completed":true,"activity_type":"assessment"},{"activity_id":"1279","activity_name":"F2 - Lesson 10","activity_slot":"19","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1294","activity_name":"F2- Assessment 10","activity_slot":"20","activity_completed":true,"activity_type":"assessment"},{"activity_id":"1280","activity_name":"F2 - Lesson 11","activity_slot":"21","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1295","activity_name":"F2- Assessment 11","activity_slot":"22","activity_completed":true,"activity_type":"assessment"},{"activity_id":"1281","activity_name":"F2 - Lesson 12","activity_slot":"23","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1296","activity_name":"F2- Assessment 12","activity_slot":"24","activity_completed":true,"activity_type":"assessment"},{"activity_id":"1282","activity_name":"F2 - Lesson 13","activity_slot":"25","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1297","activity_name":"F2- Assessment 13","activity_slot":"26","activity_completed":true,"activity_type":"assessment"},{"activity_id":"1283","activity_name":"F2 - Lesson 14","activity_slot":"27","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1298","activity_name":"F2- Assessment 14","activity_slot":"28","activity_completed":true,"activity_type":"assessment"},{"activity_id":"1284","activity_name":"F2 - Lesson 15","activity_slot":"29","activity_completed":true,"activity_type":"lesson"},{"activity_id":"1299","activity_name":"F2- Assessment 15","activity_slot":"30","activity_completed":true,"activity_type":"assessment"}]},
            {"module_id":34,"module_name":"Vector Art","module_code":"CA2","module_completed":true,"total_activities":[{"activity_id": "1539", "activity_name": "CA2 - lesson 1", "activity_slot": "1", "activity_type": "lesson", "activity_completed": true},{"activity_id": "1540", "activity_name": "CA2 - lesson 2", "activity_slot": "2", "activity_type": "lesson", "activity_completed": true}, {"activity_id": "1560", "activity_name": "CA2- Assessment 1", "activity_slot": "3", "activity_type": "assessment", "activity_completed": true}, {"activity_id": "1541", "activity_name": "CA2 - lesson 3", "activity_slot": "4", "activity_type": "lesson", "activity_completed": true}, {"activity_id": "1542", "activity_name": "CA2 - lesson 4", "activity_slot": "5", "activity_type": "lesson", "activity_completed": true}, {"activity_id": "1561", "activity_name": "CA2- Assessment 2", "activity_slot": "6", "activity_type": "assessment", "activity_completed": true}, {"activity_id": "1543", "activity_name": "CA2 - lesson 5", "activity_slot": "7", "activity_type": "lesson", "activity_completed": true}, {"activity_id": "1544", "activity_name": "CA2 - lesson 6", "activity_slot": "8", "activity_type": "lesson", "activity_completed": true}, {"activity_id": "1562", "activity_name": "CA2- Assessment 3", "activity_slot": "9", "activity_type": "assessment", "activity_completed": true}, {"activity_id": "1546", "activity_name": "CA2 - lesson 7", "activity_slot": "10", "activity_type": "lesson", "activity_completed": true}, {"activity_id": "1547", "activity_name": "CA2 - lesson 8", "activity_slot": "11", "activity_type": "lesson", "activity_completed": true}, {"activity_id": "1563", "activity_name": "CA2- Assessment 4", "activity_slot": "12", "activity_type": "assessment", "activity_completed": true}, {"activity_id": "1548", "activity_name": "CA2 - lesson 9", "activity_slot": "13", "activity_type": "lesson", "activity_completed": true}, {"activity_id": "1549", "activity_name": "CA2 - lesson 10", "activity_slot": "14", "activity_type": "lesson", "activity_completed": true}, {"activity_id": "1564", "activity_name": "CA2- Assessment 5", "activity_slot": "15", "activity_type": "assessment", "activity_completed": true}]},
            {"module_id":35,"module_name":"Seamless Patterns","module_code":"CM2","module_completed":true,"total_activities":[{"activity_id":"403","activity_type":"assessment","activity_name":"VA placeholder","module_id":"35","module_code":"CM2","activity_slot":"1","activity_completed":true},{"activity_id":"1550","activity_name":"CM2 - lesson 1","activity_slot":"1","activity_type":"lesson","activity_completed":true},{"activity_id":"1551","activity_name":"CM2 - lesson 2","activity_slot":"2","activity_type":"lesson","activity_completed":true},{"activity_id":"1569","activity_name":"CM2- Assessment 1","activity_slot":"3","activity_type":"assessment","activity_completed":true},{"activity_id":"1552","activity_name":"CM2 - lesson 3","activity_slot":"4","activity_type":"lesson","activity_completed":true},{"activity_id":"1553","activity_name":"CM2 - lesson 4","activity_slot":"5","activity_type":"lesson","activity_completed":true},{"activity_id":"1570","activity_name":"CM2- Assessment 2","activity_slot":"6","activity_type":"assessment","activity_completed":true},{"activity_id":"1554","activity_name":"CM2 - lesson 5","activity_slot":"7","activity_type":"lesson","activity_completed":true},{"activity_id":"1555","activity_name":"CM2 - lesson 6","activity_slot":"8","activity_type":"lesson","activity_completed":true},{"activity_id":"1571","activity_name":"CM2- Assessment 3","activity_slot":"9","activity_type":"assessment","activity_completed":true},{"activity_id":"1556","activity_name":"CM2 - lesson 7","activity_slot":"10","activity_type":"lesson","activity_completed":true},{"activity_id":"1557","activity_name":"CM2 - lesson 8","activity_slot":"11","activity_type":"lesson","activity_completed":true},{"activity_id":"1572","activity_name":"CM2- Assessment 4","activity_slot":"12","activity_type":"assessment","activity_completed":true},{"activity_id":"1558","activity_name":"CM2 - lesson 9","activity_slot":"13","activity_type":"lesson","activity_completed":true},{"activity_id":"1559","activity_name":"CM2 - lesson 10","activity_slot":"14","activity_type":"lesson","activity_completed":true},{"activity_id":"1573","activity_name":"CM2- Assessment 5","activity_slot":"15","activity_type":"assessment","activity_completed":true}]},
            {"module_id":36,"module_name":"Landing Page","module_code":"CW2","module_completed":true,"total_activities":[{"activity_id":"414","activity_type":"assessment","activity_name":"SP placeholder","module_id":"36","module_code":"CW2","activity_slot":"1","activity_completed":true},{"activity_id":"1652","activity_type":"lesson","activity_name":"CW2- Lesson 1","activity_slot":"1","activity_completed":true},{"activity_id":"1653","activity_type":"lesson","activity_name":"CW2- Lesson 2","activity_slot":"2","activity_completed":true},{"activity_id":"1662","activity_type":"assessment","activity_name":"CW2- Assessment 1","activity_slot":"3","activity_completed":true},{"activity_id":"1654","activity_type":"lesson","activity_name":"CW2- Lesson 3","activity_slot":"4","activity_completed":true},{"activity_id":"1655","activity_type":"lesson","activity_name":"CW2- Lesson 4","activity_slot":"5","activity_completed":true},{"activity_id":"1663","activity_type":"assessment","activity_name":"CW2- Assessment 2","activity_slot":"6","activity_completed":true},{"activity_id":"1656","activity_type":"lesson","activity_name":"CW2- Lesson 5","activity_slot":"7","activity_completed":true},{"activity_id":"1657","activity_type":"lesson","activity_name":"CW2- Lesson 6","activity_slot":"8","activity_completed":true},{"activity_id":"1664","activity_type":"assessment","activity_name":"CW2- Assessment 3","activity_slot":"9","activity_completed":true},{"activity_id":"1658","activity_type":"lesson","activity_name":"CW2- Lesson 7","activity_slot":"10","activity_completed":true},{"activity_id":"1659","activity_type":"lesson","activity_name":"CW2- Lesson 8","activity_slot":"11","activity_completed":true},{"activity_id":"1665","activity_type":"assessment","activity_name":"CW2- Assessment 4","activity_slot":"12","activity_completed":true},{"activity_id":"1660","activity_type":"lesson","activity_name":"CW2- Lesson 9","activity_slot":"13","activity_completed":true},{"activity_id":"1661","activity_type":"lesson","activity_name":"CW2- Lesson 10","activity_slot":"14","activity_completed":true},{"activity_id":"1666","activity_type":"assessment","activity_name":"CW2- Assessment 5","activity_slot":"15","activity_completed":true}]},
            {"module_id":38,"module_name":"Pro","module_code":"A2","module_completed":true,"total_activities":[{"activity_id":"1979","activity_name":"A2 - lesson 1","activity_slot":"1","activity_type":"lesson","activity_completed":true},{"activity_id":"1980","activity_name":"A2 - lesson 2","activity_slot":"2","activity_type":"lesson","activity_completed":true},{"activity_id":"1985","activity_name":"A2 - Assessment 1","activity_slot":"3","activity_type":"assessment","activity_completed":true},{"activity_id":"1981","activity_name":"A2 - lesson 3","activity_slot":"4","activity_type":"lesson","activity_completed":true},{"activity_id":"1982","activity_name":"A2 - lesson 4","activity_slot":"5","activity_type":"lesson","activity_completed":true},{"activity_id":"1986","activity_name":"A2 - Assessment 2","activity_slot":"6","activity_type":"assessment","activity_completed":true},{"activity_id":"1983","activity_name":"A2 - lesson 5","activity_slot":"7","activity_type":"lesson","activity_completed":true},{"activity_id":"1987","activity_name":"A2 - Assessment 3","activity_slot":"8","activity_type":"assessment","activity_completed":true}]},
            {"module_id":39,"module_name":"AI Coding","module_code":"F3","module_completed":true,"total_activities":[{"activity_id":"406","activity_type":"assessment","activity_name":"AI placeholder","module_id":"39","module_code":"F3","activity_slot":"1","activity_completed":true}]},{"module_id":40,"module_name":"Algorithmic Art","module_code":"CA3","module_completed":true,"total_activities":[{"activity_id":"408","activity_type":"assessment","activity_name":"DD placeholder","module_id":"40","module_code":"CA3","activity_slot":"1","activity_completed":true}]},{"module_id":41,"module_name":"Generative Pattern","module_code":"CM3","module_completed":true,"total_activities":[{"activity_id":"410","activity_type":"assessment","activity_name":"AA placeholder","module_id":"41","module_code":"CM3","activity_slot":"1","activity_completed":true}]},{"module_id":43,"module_name":"Data Dashboard","module_code":"CW3","module_completed":true,"total_activities":[{"activity_id":"412","activity_type":"assessment","activity_name":"GP placeholder","module_id":"43","module_code":"CW3","activity_slot":"1","activity_completed":true}]},{"module_id":44,"module_name":"Master","module_code":"A3","module_completed":true,"total_activities":[{"activity_id":"413","activity_type":"assessment","activity_name":"M placeholder","module_id":"44","module_code":"A3","activity_slot":"1","activity_completed":true}]}],"Skills":[{"skill1":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill2":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill3":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill4":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill5":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill6":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill7":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill8":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill9":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill10":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill11":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill12":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill13":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill14":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill15":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill16":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill17":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill18":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill19":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}},{"skill20":{"sk1":true,"sk2":true,"sk3":true,"sk4":true,"sk5":true}}]}
            let jsonString = JSON.stringify(jsonData);

            sessionStorage.setItem('studentData', jsonString);
            console.log("teacher data", jsonString);
            processStudentData();
        }
    } else {
        processStudentData();
    }
}

// Function to process student data
function processStudentData() {
    const retrievedData = sessionStorage.getItem('studentData');
    if (retrievedData) {
        let parsedData = JSON.parse(retrievedData);
        console.log("parsedData", parsedData.Skills[0].skill1.sk1);
    } else {
        console.error("No student data found in sessionStorage");
    }
}

async function fetchTrack3Completions(student_id, parsedData) {
    const TRACK3_CODES = ['F3', 'CA3', 'CM3', 'CW3', 'A3'];
    try {
        const results = await Promise.all(
            TRACK3_CODES.map(code =>
                fetch(home_url + `wp-json/myplugin/v1/track3/progress?student_id=${student_id}&module_code=${code}`)
                    .then(r => r.json())
            )
        );
        console.log( "results: ", results)
        TRACK3_CODES.forEach((code, i) => {
            const mod = parsedData.Modules.find(m => m.module_code === code);
            if (mod) mod.module_completed = results[i].module_completed;
            console.log(
                `[Track3] ${code} | completed_ids: [${results[i].completed_activity_ids}] | module_completed: ${results[i].module_completed}`
            );
        });
    } catch (err) {
        console.error('Track 3 completion fetch error', err);
    }
    return parsedData;
}

function isModuleUnlocked(i, parsedData) {
    if (i % 5 === 0) return true; // first in each track always unlocked
    return parsedData.Modules[i - 1]?.module_completed === true;
}

// Fetch and process overview data
async function fetchOverviewData() {
    let arr = [];
    const response = await fetch(home_url + 'wp-json/v1/overview');
    if (!response.ok) {
        throw new Error('issue in overview fetch request');
    }
    const data = await response.json();
    data.forEach(dt => {
        dt.module_name = dt.module_name.replace(/&#8211;/g, '-');
        dt.module_name = dt.module_name.replace(/&#038;/g, '&');
    });
    console.log(data);
    arr = data;
    let parsedData = JSON.parse(sessionStorage.getItem('studentData'));
    console.log('arr', arr);
    console.log(parsedData.Modules);

    // Initialize and update track unlock status before building UI
    if (user_role === 'student') {
        parsedData = await fetchTrack3Completions(parsedData.student_id, parsedData);
    }

    let col1 = document.getElementById('col1');
    let col2 = document.getElementById('col2');
    let col3 = document.getElementById('col3');

    for (let i = 0; i < arr.length; i++) {
        if (i < 5)
            colConstruct(arr, i, col1, parsedData);
        else if (i < 10)
            colConstruct(arr, i, col2, parsedData);
        else if (i < 15)
            colConstruct(arr, i, col3, parsedData);
    }
}

// Function to construct columns
function colConstruct(arr, i, col, parsedData) {
    let svg1Container = document.getElementById("svg1Container");
    let svg2Container = document.getElementById("svg2Container");
    let anchor = document.createElement('a');
    anchor.setAttribute('href', home_url + `courses/?id=${arr[i].module_code}`);
    anchor.addEventListener('dragstart', (e) => e.preventDefault());
    anchor.setAttribute('draggable','false');
    let div = document.createElement('div');
    if (i === 0 || i === 5 || i === 10)
        div.classList.add('border');
    div.classList.add('inner');

    let span = document.createElement('span');
    let img = document.createElement('img');
    console.log(parsedData);
    console.log(arr);
    const svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
    svg.setAttribute("width", "270");
    svg.setAttribute("height", "50");

    const line = document.createElementNS("http://www.w3.org/2000/svg", "line");
    line.setAttribute("x1", "130");
    line.setAttribute("y1", "50");
    line.setAttribute("x2", "130");
    line.setAttribute("y2", "0");
    line.setAttribute("stroke-width", "3");

    const svg2 = document.createElementNS("http://www.w3.org/2000/svg", "svg");
    svg2.setAttribute("width", "60");
    svg2.setAttribute("height", "420");
    const polyline1 = document.createElementNS('http://www.w3.org/2000/svg', "polyline");
    polyline1.setAttribute("points", "30,410 0,410 30,410 30,50 60,50 30,50");
    polyline1.setAttribute("stroke", "white");
    polyline1.setAttribute("stroke-width", "4");

    const svg3 = document.createElementNS("http://www.w3.org/2000/svg", "svg");
    svg3.setAttribute("width", "60");
    svg3.setAttribute("height", "420");
    const polyline2 = document.createElementNS('http://www.w3.org/2000/svg', "polyline");
    polyline2.setAttribute("points", "30,410 0,410 30,410 30,50 60,50 30,50");
    polyline2.setAttribute("stroke", "white");
    polyline2.setAttribute("stroke-width", "4");

    let button = document.createElement('button');

    if (parsedData.Modules[i].module_completed === true) {
        img.setAttribute('src', home_url + 'wp-content/themes/cc-theme/img/tick.png');

        if (i === 4) {
            polyline1.setAttribute("stroke", "red");
        } else if (i === 9) {
            polyline2.setAttribute("stroke", "red");
        } else {
            line.setAttribute("stroke", "red");
        }
        button.style.cursor = "pointer";
    } else if (isModuleUnlocked(i, parsedData)) {
        img.setAttribute('src', home_url + 'wp-content/themes/cc-theme/img/play.png');
        line.setAttribute("stroke", "white");
        polyline1.setAttribute("stroke", "white");
        polyline2.setAttribute("stroke", "white");
        button.style.cursor = "pointer";
        img.style.cursor = "pointer";
    } else {
        img.setAttribute('src', home_url + 'wp-content/themes/cc-theme/img/lock.png');
        line.setAttribute("stroke", "white");
        button.style.cursor = "not-allowed";
        img.style.cursor = "not-allowed";
        anchor.addEventListener('click', handleClick);
    }

    console.log(i);
    button.textContent = arr[i].module_name;
    if (i === 0 || i === 5 || i === 10) {
        button.classList.add('btn_top', 'green');
        img.classList.add('green');
    }
    if (i === 1 || i === 6 || i === 11) {
        button.classList.add('btn_top', 'pink');
        img.classList.add('pink');
    }
    if (i === 2 || i === 7 || i === 12) {
        button.classList.add('btn_top', 'orangered');
        img.classList.add('orangered');
    }
    if (i === 3 || i === 8 || i === 13) {
        button.classList.add('btn_top', 'yellow');
        img.classList.add('yellow');
    }
    if (i === 4 || i === 9 || i === 14) {
        button.classList.add('btn_top', 'skyblue');
        img.classList.add('skyblue');
    }
    div.appendChild(img);
    div.appendChild(span);
    div.appendChild(button);

    // Append the div to the anchor element
    anchor.appendChild(div);
    col.appendChild(anchor);

    if (i !== 4 && i !== 9 && i !== 14) {
        svg.appendChild(line);
        col.appendChild(svg);
    } else if (i === 4) {
        svg2.appendChild(polyline1);
        svg1Container.appendChild(svg2);
    } else if (i === 9) {
        svg3.appendChild(polyline2);
        svg2Container.appendChild(svg3);
    }
}

const handleClick = (e) => {
    e.preventDefault();
    // Add your custom logic here
};

// Main function to run all fetch operations
async function main() {
    try {
        initializeLocalStorage();
        clearLocalStorage();
        await fetchData(home_url+ 'wp-json/v1/courses/', 'courseData');
        await fetchData(home_url+ 'wp-json/v1/practice/', 'practiceData');
        await fetchData(home_url+ 'wp-json/v1/skills/', 'skillData');
        await fetchData(home_url+ 'wp-json/v1/project/', 'projectData');
        await fetchStudentData();
        await fetchOverviewData();
    } catch (error) {
        console.error("Error fetching data:", error);
    }
}

main();
