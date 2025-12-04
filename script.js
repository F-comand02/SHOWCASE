
document.addEventListener('DOMContentLoaded', () => {
    
    const weightInput = document.getElementById('weight');
    const heightCmInput = document.getElementById('heightCm');
    const ageInput = document.getElementById('age');
    const genderMale = document.getElementById('gender-male');
    const genderFemale = document.getElementById('gender-female');
    const activityLevelSelect = document.getElementById('activityLevel');
    const resetButton = document.getElementById('resetButton');

    
    const bmiValueEl = document.getElementById('bmi-value');
    const bmiCategoryEl = document.getElementById('bmi-category');
    const bmrValueEl = document.getElementById('bmr-value');
    const tdeeValueEl = document.getElementById('tdee-value');

    
    const calculateMetrics = () => {
        
        const weight = parseFloat(weightInput.value);
        const heightCm = parseFloat(heightCmInput.value);
        const age = parseInt(ageInput.value);
        const gender = genderMale.checked ? 'male' : 'female';
        const activityMultiplier = parseFloat(activityLevelSelect.value);

        
        if (isNaN(weight) || isNaN(heightCm) || isNaN(age) || weight <= 0 || heightCm <= 0 || age <= 0) {
            updateResults({ bmi: '--', category: 'Masukkan semua data untuk perhitungan.', bmr: '--', tdee: '--' });
            return;
        }

        
        const heightM = heightCm / 100; 
        const bmi = weight / (heightM * heightM);

        let bmiCategory;
        let categoryClass; 
        let pulseClass; 

        
        if (bmi < 18.5) {
            bmiCategory = 'Kekurangan Berat Badan (Underweight)';
            categoryClass = 'bg-category-yellow';
            pulseClass = 'text-pulse-yellow';
        } else if (bmi >= 18.5 && bmi < 25) {
            bmiCategory = 'Berat Badan Normal (Healthy)';
            categoryClass = 'bg-category-green';
            pulseClass = 'text-pulse-green';
        } else if (bmi >= 25 && bmi < 30) {
            bmiCategory = 'Kelebihan Berat Badan (Overweight)';
            categoryClass = 'bg-category-orange';
            pulseClass = 'text-pulse-orange';
        } else {
            bmiCategory = 'Obesitas (Obese)';
            categoryClass = 'bg-category-red';
            pulseClass = 'text-pulse-red';
        }

        
        let bmr = (10 * weight) + (6.25 * heightCm) - (5 * age);
        
        
        if (gender === 'male') {
            bmr += 5;
        } else { // female
            bmr -= 161;
        }
        
        
        const tdee = bmr * activityMultiplier;

        
        updateResults({
            bmi: bmi.toFixed(1),
            category: bmiCategory,
            bmr: Math.round(bmr),
            tdee: Math.round(tdee),
            categoryClass: categoryClass,
            pulseClass: pulseClass
        });
    };

    
    const updateResults = ({ bmi, category, bmr, tdee, categoryClass, pulseClass }) => {
        
        const removeClasses = (el, prefix) => {
            Array.from(el.classList).forEach(className => {
                if (className.startsWith(prefix)) {
                    el.classList.remove(className);
                }
            });
        };

        
        bmiValueEl.textContent = bmi;
        removeClasses(bmiValueEl, 'text-pulse-');
        bmiValueEl.classList.add(pulseClass || 'text-sky-400'); 

        
        bmiCategoryEl.textContent = category;
        removeClasses(bmiCategoryEl, 'bg-category-');
        bmiCategoryEl.classList.add(categoryClass || 'bg-category-default'); 

        
        bmrValueEl.textContent = bmr;
        removeClasses(bmrValueEl, 'text-pulse-');
        bmrValueEl.classList.add(pulseClass || 'text-sky-400');
        
        tdeeValueEl.textContent = tdee;
        removeClasses(tdeeValueEl, 'text-pulse-');
        tdeeValueEl.classList.add(pulseClass || 'text-sky-400');
    };

    const inputElements = [weightInput, heightCmInput, ageInput, activityLevelSelect, genderMale, genderFemale];
    inputElements.forEach(el => {
        
        el.addEventListener('input', calculateMetrics); 
        
        el.addEventListener('change', calculateMetrics); 
    });

    
    resetButton.addEventListener('click', () => {
        weightInput.value = '';
        heightCmInput.value = '';
        ageInput.value = '';
        genderMale.checked = true; 
        genderFemale.checked = false; 
        activityLevelSelect.value = '1.2';
        
        
        updateResults({ bmi: '--', category: 'Masukkan semua data untuk perhitungan.', bmr: '--', tdee: '--' });

        
        weightInput.focus();
    });

    
    calculateMetrics();
});