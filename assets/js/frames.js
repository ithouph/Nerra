/*!
 *
 *   MS SHOP v2.0
 *   Author: MOHAMEDOU SID'AHMED
 *	 Website: MOHAMEDOU SID'AHMED https://www.naatlicom.php2h.com/
 *   License: Open source - MIT
 *       
 */


'use strict';


var dialog = new function() { 

  this.show = function(action, key, msg, callback) {
  var actions=document.getElementById("action");
  var role = document.getElementById('modal');
      role.style.display = '';
      role.classList.add('visible');
  var dialog = actions.querySelector(action);
      dialog.classList.add('show');
  var dialogHeader = dialog.querySelector('.dialog-header > h5');
      dialogHeader.textContent = key;
  var dialogBody = dialog.querySelector('#dialog-body');
      dialogBody.textContent = msg;
  this.callback = callback;
  };
  this.okay = function () {
    this.callback();
    this.close();
  }
  this.close = function () {
  var dialog = document.getElementsByClassName('dialog'),
      i;
  for (i = 0; i < dialog.length; i++){
      dialog[i].classList.remove('show');
  }
  var role = document.getElementById('modal')
    role.classList.remove('visible');
    role.style.display = '';
  }
}



var modal = new function() { 
  
  this.show = function (action, key,callback) {
  var actions = document.getElementById("action");
  var dialog = actions.querySelector(action);
      dialog.classList.add('show');
  var role = document.getElementById('modal');
      role.style.display = '';
      role.classList.add('visible');
  var dialogHeader = dialog.querySelector('.dialog-header > h5');
      dialogHeader.textContent = key;
  this.callback = callback;
  };        
  this.okay = function () {
      this.callback();
      this.close();
  }
  this.close = function () {
  var dialog = document.getElementsByClassName('dialog'),
      i;
  for (i = 0; i < dialog.length; i++){
      dialog[i].classList.remove('show');
  }  
  var role = document.getElementById('modal')
      role.classList.remove('visible');
      role.style.display = '';

  }
}

function requiredNum(evt){
  var ch = String.fromCharCode(evt.which);
  if (!(/[0-9]/.test(ch))) {
    evt.preventDefault();
  }
}

function requiredCase(string) {
  return string.split(/[A-z]/).join(''); 
}


function requiredString(evt) {
   var ch = String.fromCharCode(evt.which);
  if (!(/[A-z]/.test(ch))) {
    evt.preventDefault();
  }
}


function requiredSpace(event) {
  var key = event ? event.which : window.event.keyCode;
  if (key == 32) return false;
}

function reSpace(string) {
  return string.split(' ').join('');
}

function dropdown(){
  var dropdownBtn = document.getElementsByClassName('dropdown-button'),
    i;
  for (i = 0; i < dropdownBtn.length; i++){
    dropdownBtn[i].addEventListener('click', function() {
      this.nextElementSibling.classList.toggle('dropdown-show');
    });

  }
} 



function readURL(input){
if (input.files && input.files[0]) {
  var reader = new FileReader();
  reader.onload = function(e) {
    document.getElementById('visible').setAttribute('src', e.target.result)
  };
  reader.readAsDataURL(input.files[0]);
  }
} 

function lineChart(ctx,type,labels,datasets) {
  var ctx = document.getElementById(ctx).getContext('2d');
  var myChart = new Chart(ctx, {
  type: type,
  data: {
  labels: labels,
 datasets: datasets,
 options: { responsive: true },
 animation: { animateRotate:true }
 }
 });
}

function pieChart(ctx,type,labels,datasets) {
  var ctx = document.getElementById(ctx).getContext('2d');
  var myChart = new Chart(ctx, {
  type: type,
  data: {
  labels: labels,
 datasets: datasets,
 options: { cutoutPercentage: 50,responsive: true },
  animation: { animateRotate:true }
 }
 });
}


/*--------------------------{ JQUERY  }-------------------------------*/

function tabs() {
  $('.tabs li').on('click',function () {
  $(this).addClass('tab-active').siblings().removeClass('tab-active');

  $('.tab-content > div').hide();

  $($(this).data('tab')).fadeIn();
  })
}  


function listTabs() {
  $('.list li').on('click',function () {
  $(this).addClass('visible').siblings().removeClass('visible');

  $('.list-content > div').hide();

  $($(this).data('list')).fadeIn();
  })
} 

function fetch(code,sel) {
 var fetch = code; 
 $.ajax({  
    url:"../config/fetch.php",  
    method:"POST", 
    data:{fetch:fetch},
    success:function(data){  
       $(sel).html(data);  
    }  
 });  
} 


function isNotEmpty(caller) {
  if ($("#"+caller+"").val() == '' && $("#"+caller+"").val() == 0) {
      $("#"+caller+"").focus(); 
      return false;
  } else {

      return true;
  }
}


function getPaging(argument,pageLength) {
$(argument).DataTable({
  pageLength: pageLength,
  searching: false,
  paging: {
  select: false,
},
  info: false,
  order: []
});

}

function alerts(caller,ico,message) {
  var box = null;
      box = '<div class="alert alert-'+caller+'">';
      box += '<i class="fa '+ico+' alert-icon"></i>';
      box += message;
      box += '</div>';
  
  return box;
}

function color(){
  var R = Math.floor(Math.random() * 133 + 100),
      G = Math.floor(Math.random() * 133 + 100),
      B = Math.floor(Math.random() * 133 + 100);
  const rgba = 'rgba('+R+','+G+','+B+',.3)',
        rgb = 'rgb('+R / 2+','+G  / 2+','+B / 2+')';  
  return { rgba, rgb };
}




