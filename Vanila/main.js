document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.packet-btn');
    const packets = document.querySelectorAll('.packet-cards');

    // По умолчанию активируем первую кнопку и карточку (индивидуальный формат)
    buttons[0].classList.add('active-packet-btn');
    packets[0].classList.add('active-packet');

    buttons.forEach(button => {
        button.addEventListener('click', function() {
            // Убираем активность у всех кнопок
            buttons.forEach(btn => btn.classList.remove('active-packet-btn'));
            // Делаем активной текущую кнопку
            this.classList.add('active-packet-btn');

            // Получаем data-id кнопки
            const packetId = this.getAttribute('data-id');
            
            // Скрываем все карточки и убираем класс активности
            packets.forEach(packet => {
                packet.classList.remove('active-packet');
            });
            
            // Показываем нужную карточку
            document.getElementById(packetId).classList.add('active-packet');
        });
    });
});
document.addEventListener('DOMContentLoaded', function() {
    const mql = window.matchMedia('(max-width: 600px)');
    
    function handleViewportChange(e) {
        if (e.matches) {
            // Мобильный вид: аккордеон
            document.querySelectorAll('.accordion-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    toggleAccordion(this);
                });
            });
            
            // Обработчик для кнопки "Свернуть"
            document.querySelectorAll('.collapse-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const accordionBtn = this.closest('.packet-accordion').querySelector('.accordion-btn');
                    toggleAccordion(accordionBtn);
                });
            });
            
            // Открываем первую карточку по умолчанию в мобильном виде
            const firstAccordionBtn = document.querySelector('.accordion-btn');
            if (firstAccordionBtn && !firstAccordionBtn.classList.contains('accordion-open')) {
                firstAccordionBtn.classList.add('accordion-open');
                firstAccordionBtn.nextElementSibling.classList.add('accordion-open');
            }
        } else {
            // Десктоп: переключение табов
            document.querySelectorAll('.packet-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    document.querySelectorAll('.packet-btn').forEach(b => b.classList.remove('active'));
                    document.querySelectorAll('.packet-cards').forEach(card => {
                        card.classList.remove('active', 'accordion-open');
                    });
                    this.classList.add('active');
                    document.getElementById(id).classList.add('active');
                });
            });
            // Активируем первую карточку по умолчанию
            document.querySelector('.packet-btn').classList.add('active');
            document.querySelector('.packet-cards').classList.add('active');
        }
    }
    
    function toggleAccordion(btn) {
        const isOpen = btn.classList.contains('accordion-open');
        const container = btn.nextElementSibling;
        
        // Закрываем все другие аккордеоны
        document.querySelectorAll('.accordion-btn').forEach(otherBtn => {
            if (otherBtn !== btn) {
                otherBtn.classList.remove('accordion-open');
                otherBtn.nextElementSibling.classList.remove('accordion-open');
            }
        });
        
        // Переключаем текущий
        btn.classList.toggle('accordion-open');
        container.classList.toggle('accordion-open');
    }
    
    // Запускаем при загрузке и при изменении размера
    mql.addListener(handleViewportChange);
    handleViewportChange(mql);
});
window.addEventListener('scroll', () => {
  const cards = document.querySelectorAll('.about_content-card');
  const scrollY = window.scrollY;
  const stackOffset = 8; // Отступ между карточками в стопке
  const maxScrollForEffect = 300; // Максимальный скролл, после которого анимация завершена

  cards.forEach((card, index) => {
    // Исходная позиция (развернутое состояние)
    const originalY = 120 + (index * 220); 
    
    // Целевая позиция (схлопнутое состояние)
    const targetYBase = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--target-y-base'));
    const targetY = targetYBase + (index * stackOffset); 

    // Прогресс скролла (0–1), определяет, насколько карточка схлопнута
    const scrollProgress = Math.min(scrollY / maxScrollForEffect, 1); 

    // Гарантируем минимальный отступ даже при полной прокрутке
    const minOffset = index * stackOffset;
    
    // Плавное перемещение с гарантированным отступом
    const newY = Math.max(targetYBase, originalY - (originalY - targetYBase) * scrollProgress) + minOffset;
    
    card.style.top = `${newY}px`;

    // Плавное усиление тени
    // const shadowBlur = 3 + (12 * scrollProgress);
    // const shadowY = 3 + (10 * scrollProgress);
    // card.style.boxShadow = `0 ${shadowY}px ${shadowBlur}px rgba(0,0,0,0.2)`;
  });
});
// ===== Mobile-only pricing slider (unique classes: pricing-slider-*) =====
document.addEventListener('DOMContentLoaded', function() {
	const mediaQuery500 = window.matchMedia('(max-width: 500px)');
	const mediaQuery820 = window.matchMedia('(max-width: 820px)');
	const pricingBlock = document.querySelector('.pricing-block');
	if (!pricingBlock) return;

	let sliderContainer = null;
	let sliderTrack = null;
	let currentIndex = 0;
	let originalSections = [];

	function activatePricingSlider() {
    if (sliderContainer) return;
    // Берём только прямых детей .pricing-block
    originalSections = Array.from(pricingBlock.children).filter(function (
      child
    ) {
      return child.classList && child.classList.contains("pricing-section");
    });
    if (originalSections.length < 2) return;

    sliderContainer = document.createElement("div");
    sliderContainer.className = "pricing-slider-container";

    sliderTrack = document.createElement("div");
    sliderTrack.className = "pricing-slider-track";

    originalSections.forEach(function (section) {
      const slide = document.createElement("div");
      slide.className = "pricing-slider-slide";
      slide.appendChild(section);
      sliderTrack.appendChild(slide);
    });

    sliderContainer.appendChild(sliderTrack);

    // Создаем контейнер для стрелок
    const arrowsContainer = document.createElement("div");
    arrowsContainer.className = "pricing-slider-arrows";

    // Создаем кнопки "назад" и "вперед"
    const prevBtn = document.createElement("button");
    prevBtn.type = "button";
    prevBtn.className = "pricing-slider-arrow prev";
    prevBtn.textContent = "";

    const nextBtn = document.createElement("button");
    nextBtn.type = "button";
    nextBtn.className = "pricing-slider-arrow next";
    nextBtn.textContent = "";

    // Добавляем кнопки в контейнер
    arrowsContainer.appendChild(prevBtn);
    arrowsContainer.appendChild(nextBtn);

    // Добавляем контейнер со стрелками в слайдер
    sliderContainer.appendChild(arrowsContainer); // Замени sliderContainer на ваш элемент слайдера

    // Вставляем слайдер на место первой секции
    pricingBlock.insertBefore(
      sliderContainer,
      pricingBlock.querySelector(".pricing-section")
    );

    currentIndex = 0;
    updateTransform();

    prevBtn.addEventListener("click", function () {
      slideTo(currentIndex - 1);
    });
    nextBtn.addEventListener("click", function () {
      slideTo(currentIndex + 1);
    });
  }

	function slideTo(index) {
		const total = sliderTrack ? sliderTrack.children.length : 0;
		if (!total) return;
		if (index < 0) index = total - 1;
		if (index >= total) index = 0;
		currentIndex = index;
		updateTransform();
	}

	function updateTransform() {
		if (!sliderTrack) return;
		sliderTrack.style.transform = 'translateX(' + (-currentIndex * 100) + '%)';
	}

	function destroyPricingSlider() {
		if (!sliderContainer) return;
		// Возвращаем секции обратно в .pricing-block в исходном порядке
		Array.from(sliderTrack.children).forEach(function(slide) {
			const section = slide.querySelector('.pricing-section');
			if (section) {
				pricingBlock.appendChild(section);
			}
		});
		sliderContainer.remove();
		sliderContainer = null;
		sliderTrack = null;
		currentIndex = 0;
	}

	function handleViewportChange500(e) {
		if (e.matches) {
			activatePricingSlider();
		} else {
			// Проверяем, не нужно ли активировать слайдер для 820px
			if (!mediaQuery820.matches) {
				destroyPricingSlider();
			}
		}
	}

	function handleViewportChange820(e) {
		if (e.matches) {
			activatePricingSlider();
		} else {
			// Проверяем, не нужно ли активировать слайдер для 500px
			if (!mediaQuery500.matches) {
				destroyPricingSlider();
			}
		}
	}

	mediaQuery500.addListener(handleViewportChange500);
	mediaQuery820.addListener(handleViewportChange820);
	
	// Проверяем текущее состояние при загрузке
	handleViewportChange500(mediaQuery500);
	handleViewportChange820(mediaQuery820);

	window.addEventListener('resize', function() {
		if (sliderTrack) updateTransform();
	});
});
