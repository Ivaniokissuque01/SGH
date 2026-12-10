

(function($) {
    /* "use strict" */
	
 var dzChartlist = function(){
	
	var screenWidth = $(window).width();	
	var dashboardData = window.dashboardData || {};
	var NewCustomers = function(){
		var options = {
		  series: [
			{
				name: 'Novos hóspedes',
				data: dashboardData.newGuestsSeries || [],
				/* radius: 30,	 */
			}, 				
		],
		chart: {
			type: 'area',
			height: 100,
			width: 156,
			toolbar: {
				show: false,
			},
			zoom: {
				enabled: false
			},
			sparkline: {
				enabled: true
			}
			
		},
		
		colors:['#16B455'],
		 //fillOpacity: 0.2,
		
		dataLabels: {
		  enabled: false,
		},

		legend: {
			show: false,
		},
		stroke: {
		  show: true,
		  width: 4,
		  curve:'smooth',
		  colors:['#16B455'],
		},
		
			
			
		
		
	/* 	grid: {
			show:false,
			borderColor: '#eee',
			padding: {
				top: 0,
				right: 0,
				bottom: 0,
				left: 0

			}
		}, */
		 states: {
                normal: {
                    filter: {
                        type: 'none',
                        value: 0
                    }
                },
                hover: {
                    filter: {
                        type: 'none',
                        value: 0
                    }
                },
                active: {
                    allowMultipleDataPointsSelection: false,
                    filter: {
                        type: 'none',
                        value: 0
                    }
                }
            },
		xaxis: {
			categories: dashboardData.newGuestsCategories || ['Jan', 'Fev', 'Mar', 'Abr', 'Mai'],
			axisBorder: {
				show: false,
			},
			axisTicks: {
				show: false
			},
			labels: {
				show: false,
				style: {
					fontSize: '12px',
				}
			},
			crosshairs: {
				show: false,
				position: 'front',
				stroke: {
					width: 1,
					dashArray: 3
				}
			},
			tooltip: {
				enabled: true,
				formatter: undefined,
				offsetY: 0,
				style: {
					fontSize: '12px',
				}
			}
		},
		yaxis: {
			show: false,
		},
		fill: {
			type:'solid',
		  opacity: 0.1,
		  colors:'#16B455'
		},
		tooltip: {
			enabled:false,
			style: {
				fontSize: '12px',
			},
			y: {
				formatter: function(val) {
					return val
				}
			}
		},
		responsive:[
			{
				breakpoint: 1601,
				options:{
					chart: {
						height:80,
					},
					
				}
			}
		]
		};

		var chartBar1 = new ApexCharts(document.querySelector("#NewCustomers"), options);
		chartBar1.render();
	 
	}	
	
	var getGuestActivitySeries = function(period){
		var activity = dashboardData.guestActivity && dashboardData.guestActivity[period] || {};

		return [{
			name: 'Entradas',
			data: activity.checkIns || []
		}, {
			name: 'Saídas',
			data: activity.checkOuts || []
		}];
	}
	var guestActivityCategories = dashboardData.guestActivityCategories || ['DOM', 'SEG', 'TER', 'QUA', 'QUI', 'SEX', 'SÁB'];
	var reservationChart = function(){
		var options = {
		 series: getGuestActivitySeries('month'),
		 chart: {
		 height: 300,
		 type: 'area',
		 toolbar:{
			 show:false
		 }
	   },
	   colors:["var(--primary)","#ff9d43"],
	   dataLabels: {
		 enabled: false
	   },
	   stroke: {
		   width:6,
		   curve: 'smooth',
	   },
	   legend:{
		   show:false
	   },
	   grid:{
		   borderColor: '#EBEBEB',
		   strokeDashArray: 6,
	   },
	   markers:{
		   strokeWidth: 6,
			hover: {
			 size: 15,
		   }
	   },
	   yaxis: {
		 labels: {
		   offsetX:-12,
		   style: {
			   colors: '#787878',
			   fontSize: '13px',
			   fontFamily: 'Poppins',
			   fontWeight: 400
			   
		   }
		 },
	   },
	   xaxis: {
		 categories: guestActivityCategories,
		 labels:{
			 style: {
			   colors: '#787878',
			   fontSize: '13px',
			   fontFamily: 'Poppins',
			   fontWeight: 400
			   
		   },
		 }
	   },
	   fill:{
		colors:["var(--rgba-primary-1)","#ff9d43"],
		   type:"solid",
		   opacity:0.1
	   },
	   tooltip: {
		 x: {
		   format: 'dd/MM/yy HH:mm'
		 },
	   },
	   };

	   var chart = new ApexCharts(document.querySelector("#reservationChart"), options);
	   chart.render();
	   
   }
   var reservationChart1 = function(){
	var options = {
	 series: getGuestActivitySeries('week'),
	 chart: {
	 height: 300,
	 type: 'area',
	 toolbar:{
		 show:false
	 }
   },
   colors:["var(--primary)","#ff9d43"],
   dataLabels: {
	 enabled: false
   },
   stroke: {
	   width:6,
	   curve: 'smooth',
   },
   legend:{
	   show:false
   },
   grid:{
	   borderColor: '#EBEBEB',
	   strokeDashArray: 6,
   },
   markers:{
	   strokeWidth: 6,
		hover: {
		 size: 15,
	   }
   },
   yaxis: {
	 labels: {
	   offsetX:-12,
	   style: {
		   colors: '#787878',
		   fontSize: '13px',
		   fontFamily: 'Poppins',
		   fontWeight: 400
		   
	   }
	 },
   },
   xaxis: {
	 categories: guestActivityCategories,
	 labels:{
		 style: {
		   colors: '#787878',
		   fontSize: '13px',
		   fontFamily: 'Poppins',
		   fontWeight: 400
		   
	   },
	 }
   },
   fill:{
	colors:["var(--rgba-primary-1)","#ff9d43"],
	   type:"solid",
	   opacity:0.1
   },
   tooltip: {
	 x: {
	   format: 'dd/MM/yy HH:mm'
	 },
   },
   };

   var chart = new ApexCharts(document.querySelector("#reservationChart1"), options);
   chart.render();
   
}
var reservationChart2 = function(){
	var options = {
	 series: getGuestActivitySeries('day'),
	 chart: {
	 height: 300,
	 type: 'area',
	 toolbar:{
		 show:false
	 }
   },
   colors:["var(--primary)","#ff9d43"],
   dataLabels: {
	 enabled: false
   },
   stroke: {
	   width:6,
	   curve: 'smooth',
   },
   legend:{
	   show:false
   },
   grid:{
	   borderColor: '#EBEBEB',
	   strokeDashArray: 6,
   },
   markers:{
	   strokeWidth: 6,
		hover: {
		 size: 15,
	   }
   },
   yaxis: {
	 labels: {
	   offsetX:-12,
	   style: {
		   colors: '#787878',
		   fontSize: '13px',
		   fontFamily: 'Poppins',
		   fontWeight: 400
		   
	   }
	 },
   },
   xaxis: {
	 categories: guestActivityCategories,
	 labels:{
		 style: {
		   colors: '#787878',
		   fontSize: '13px',
		   fontFamily: 'Poppins',
		   fontWeight: 400
		   
	   },
	 }
   },
   fill:{
	colors:["var(--rgba-primary-1)","#ff9d43"],
	   type:"solid",
	   opacity:0.1
   },
   tooltip: {
	 x: {
	   format: 'dd/MM/yy HH:mm'
	 },
   },
   };

   var chart = new ApexCharts(document.querySelector("#reservationChart2"), options);
   chart.render();
   
}
	var pieChart1 = function(){
		 var options = {
          series: dashboardData.roomAvailability || [],
          chart: {
          type: 'donut',
		  height:250,
        },
		dataLabels:{
			enabled: false
		},
		stroke: {
          width:0,
        },
		colors:['#717579','var(--primary)'],
		legend: {
              position: 'bottom',
			  show:false
            },
        responsive: [{
			  breakpoint: 1601,
			  options: {
			   chart: {
				  height:200,
				},
			  }
		},
		{
			  breakpoint: 1024,
			  options: {
			   chart: {
				  height:200,
				},
			  }
		}]
        };

        var chart = new ApexCharts(document.querySelector("#pieChart1"), options);
        chart.render();
    
	}
	
	var lineChart1 = function(){
	 var options = {
          series: [
          {
            name: 'Realizado',
            data: dashboardData.revenueComparison || []
          }
        ],
          chart: {
          height: 350,
          type: 'bar'
        },
        plotOptions: {
          bar: {
            columnWidth: '60%'
          }
        },
        colors: ['#00E396'],
        dataLabels: {
          enabled: false
        },
        legend: {
          show: true,
          showForSingleSeries: true,
          customLegendItems: ['Realizado', 'Previsto'],
          markers: {
            fillColors: ['#00E396', '#775DD0']
          }
        }
        };

        var chart = new ApexCharts(document.querySelector("#lineChart1"), options);
        chart.render();
	}
	
	var columnChart = function(){
		var options = {
			series: [{
				name: '',
				data: dashboardData.visitorCheckIns || []
			}, {
				name: '',
				data: dashboardData.visitorCheckOuts || []
			}],
			chart: {
				type: 'bar',
				height: 350,
				stacked: true,
				toolbar: {
					show: false,
				}
			},
			
			plotOptions: {
				bar: {
					columnWidth: '45%',
					borderRadius: 8,
				},
				
			},
			colors:['#717579' ,'var(--primary)'],
			stroke: {
				width: [6],
				colors: ['#fff'],
				curve: 'curve'
			},
			xaxis: {
				show: true,
				
				axisBorder: {
					show: false,
				},
				axisTicks: {
					show: false,
				},
				
				labels: {
					style: {
						colors: '#333',
						fontSize: '13px',
						fontFamily: 'Poppins',
						fontWeight: 300,
						cssClass: 'apexcharts-xaxis-label',
					},
				},
				crosshairs: {
					show: false,
				},
				
				categories: dashboardData.visitorCategories || [],
			},
			yaxis: {
				show: true,
				axisBorder: {
					show: false,
				},
				
				labels: {
					offsetX:-8,
					style: {
						colors: '#333',
						fontSize: '13px',
						fontFamily: 'Poppins',
						fontWeight: 300,
						cssClass: 'apexcharts-yaxis-label',
					},
				},
				crosshairs: {
					show: false,
				},
				
			},
			
			grid: {
				borderColor:'#eee'
			},
			toolbar: {
				enabled: false,
			},
			dataLabels: {
			  enabled: false
			},
			legend: {
				show: false,
				position: 'bottom',
				offsetY: 0
			},
			fill: {
				opacity: 1
			},
			responsive: [{
				breakpoint: 1600,
				options: {
					chart: {
						height: 300,
					},
					plotOptions: {
						bar: {
							columnWidth: '75%',
							
						},
					},
				},
				
			},
			{
				breakpoint: 1600,
				options: {
					chart: {
						height: 300,
					},
					plotOptions: {
						bar: {
							columnWidth: '75%',
							
						},
					},
				},
				
			},],

		};

		var chart = new ApexCharts(document.querySelector("#columnChart"), options);
		chart.render();
	}
	/* Function ============ */
		return {
			init:function(){
			},
			
			
			load:function(){
				NewCustomers();
				pieChart1();
				columnChart();
				reservationChart();
				reservationChart1();
				reservationChart2();
			},
			
			resize:function(){
			}
		}
	
	}();

	
		
	jQuery(window).on('load',function(){
		setTimeout(function(){
			dzChartlist.load();
		}, 2000); 
		
	});
	

     

})(jQuery);