// request permission on page load
document.addEventListener('DOMContentLoaded', function () {
  if (Notification.permission !== "granted")
    Notification.requestPermission();
});

function notifyMe(name,title) {
  if (!Notification) {
    alert('Desktop notifications not available in your browser. Try Chromium.'); 
    return;
  }

  if (Notification.permission !== "granted")
    Notification.requestPermission();
  else {
    var notification = new Notification(title, {
      icon: 'files/logo-40.png',
      body: "Hey "+name+"! You've been notified!",
    });

    notification.onclick = function () {
      window.open("http://fleet.hyvikk.space/");      
    };
    
  }

}
