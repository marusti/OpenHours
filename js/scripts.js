var d = new Date();
var weekday = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'];
document.getElementsByClassName(weekday[d.getDay()])[0].classList.add('today');