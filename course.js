  document.getElementById('courseSelect').addEventListener('change', function() {
            const selectedCourse = this.value;
            
            if (selectedCourse === 'html5') {
                // Open HTML course in a new tab
                window.open('htmlcourse.html', '_blank');
                
                // Reset the select to default option
                this.selectedIndex = 0;
            }
            
            // You can add more conditions for other courses if needed
            // Example:
            // if (selectedCourse === 'css') {
            //     window.open('csscourse.html', '_blank');
            //     this.selectedIndex = 0;
            // }
        });