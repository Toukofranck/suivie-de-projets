const ctx2= document.getElementById('doughnut').getcontext('2d');
const doughnut = new chart(ctx2,{
    type:'doughnut',
    data:{
        labels:['red','bleu','yellow','green','purple','orange'],
        dataset:[{
            label:'# of vote',
            data:[ 12 ,19 ,3 ,5 ,2 ,3 ],
            backgroundcolor:[
                  'rgba(255 , 99 , 132, 0.2)',
                  'rgba(54 , 167 , 235, 0.2)',
                  'rgba(255 , 206 , 86, 0.2)',
                  'rgba(75 , 192 , 192, 0.2)',
                  'rgba(153 , 102 , 255, 0.2)',
                  'rgba(255 , 159 , 64, 0.2)',
                
            ],
            backgroundcolor:[
                'rgba(255 , 99 , 132, 1)',
                'rgba(54 , 167 , 235, 1)',
                'rgba(255 , 206 , 86, 1)',
                'rgba(75 , 192 , 192, 1)',
                'rgba(153 , 102 , 255, 1)',
                'rgba(255 , 159 , 64, 1)',
              
          ],
          borderwidth:1
        }]
    },
    Option:{
        scales:{
            y:{
                beginAtzero:true
            }
        }
    }
});