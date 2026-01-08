(function() {
    'use strict';
    
    function initWidget() {
        // Check if Vue is loaded
        if (typeof Vue === 'undefined') {
            console.error('Floating Call Widget: Vue.js is not loaded');
            // Retry after a short delay
            setTimeout(initWidget, 100);
            return;
        }
        
        // Check if container exists
        var container = document.getElementById('fcw-widget-container');
        if (!container) {
            return;
        }
        
        // Check if data is available
        if (typeof fcwData === 'undefined') {
            console.error('Floating Call Widget: fcwData is not defined');
            return;
        }
        
        var data = fcwData;
        
        // Get position from settings - this is the source of truth
        var position = data.position || 'right';
        
        // Force positioning immediately with !important to override any CSS
        container.style.setProperty('position', 'fixed', 'important');
        container.style.setProperty('top', 'auto', 'important');
        container.style.setProperty('z-index', '9999', 'important');
        
        // Set bottom position
        var bottomValue = data.customBottom || '20px';
        container.style.setProperty('bottom', bottomValue, 'important');
        
        // Set left or right based on position setting
        if (position === 'left') {
            container.classList.remove('fcw-position-right');
            container.classList.add('fcw-position-left');
            var leftValue = data.customLeft || '20px';
            container.style.setProperty('left', leftValue, 'important');
            container.style.setProperty('right', 'auto', 'important');
        } else {
            // Default to right
            container.classList.remove('fcw-position-left');
            container.classList.add('fcw-position-right');
            var rightValue = data.customRight || '20px';
            container.style.setProperty('right', rightValue, 'important');
            container.style.setProperty('left', 'auto', 'important');
        }
        
        // Phone icon SVG
        var phoneIconSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="30" height="30"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" fill="#fff"/></svg>';
        
        // WhatsApp icon SVG
        var whatsappIconSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="30" height="30"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" fill="#fff"/></svg>';
        
        // Store container reference before Vue mounts (Vue might modify it)
        var containerBeforeVue = container.cloneNode(false);
        var containerStyles = {
            position: container.style.position || 'fixed',
            bottom: container.style.bottom || bottomValue,
            left: position === 'left' ? (container.style.left || leftValue || '20px') : 'auto',
            right: position === 'right' ? (container.style.right || rightValue || '20px') : 'auto',
            zIndex: container.style.zIndex || '9999'
        };
        
        // Create Vue app with render function
        var vueApp = new Vue({
            el: '#fcw-widget-container',
            data: {
                items: data.items || [],
                position: data.position || 'right',
                customBottom: data.customBottom || '',
                customLeft: data.customLeft || '',
                customRight: data.customRight || ''
            },
            computed: {
                widgetStyle: function() {
                    var style = {};
                    
                    if (this.customBottom) {
                        style.bottom = this.customBottom;
                    }
                    
                    if (this.position === 'left') {
                        if (this.customLeft) {
                            style.left = this.customLeft;
                        }
                    } else {
                        if (this.customRight) {
                            style.right = this.customRight;
                        }
                    }
                    
                    return style;
                },
                positionClass: function() {
                    return 'fcw-position-' + this.position;
                }
            },
            methods: {
                getIcon: function(item) {
                    return item.type === 'whatsapp' ? whatsappIconSvg : phoneIconSvg;
                },
                handleClick: function(item, event) {
                    event.preventDefault();
                    if (item.call_link) {
                        window.open(item.call_link, '_blank');
                    }
                },
                addSlideAnimation: function(index) {
                    var self = this;
                    this.$nextTick(function() {
                        var items = self.$el.querySelectorAll('.fcw-item');
                        if (items[index]) {
                            var slideClass = self.position === 'right' ? 'slide-in-right' : 'slide-in-left';
                            items[index].classList.add(slideClass);
                            
                            setTimeout(function() {
                                items[index].classList.add('pulse');
                            }, 500);
                        }
                    });
                }
            },
            render: function(createElement) {
                var self = this;
                
                if (this.items.length === 0) {
                    return createElement('div');
                }
                
                var itemElements = this.items.map(function(item, index) {
                    return createElement('a', {
                        key: index,
                        attrs: {
                            href: item.call_link,
                            target: '_blank',
                            rel: 'noopener noreferrer'
                        },
                        style: {
                            backgroundColor: item.icon_color,
                            '--pulse-color': item.icon_color
                        },
                        class: 'fcw-item',
                        on: {
                            click: function(e) {
                                self.handleClick(item, e);
                            }
                        }
                    }, [
                        createElement('span', {
                            domProps: {
                                innerHTML: self.getIcon(item)
                            }
                        }),
                        item.text ? createElement('span', {
                            class: ['fcw-item-text', self.positionClass]
                        }, item.text) : null
                    ]);
                });
                
                return createElement('div', {
                    class: 'fcw-widget'
                }, itemElements);
            },
            mounted: function() {
                var self = this;
                
                // CRITICAL: Reapply positioning immediately after Vue mounts
                // Vue might have removed or modified the container styles
                var container = this.$el;
                
                // Get position values
                var bottomVal = self.customBottom || '20px';
                var leftVal = self.customLeft || '20px';
                var rightVal = self.customRight || '20px';
                
                // Force all positioning styles with !important
                container.style.setProperty('position', 'fixed', 'important');
                container.style.setProperty('top', 'auto', 'important');
                container.style.setProperty('z-index', '9999', 'important');
                container.style.setProperty('bottom', bottomVal, 'important');
                
                // Set left or right based on position
                container.classList.remove('fcw-position-right', 'fcw-position-left');
                container.classList.add(self.positionClass);
                
                if (self.position === 'left') {
                    container.style.setProperty('left', leftVal, 'important');
                    container.style.setProperty('right', 'auto', 'important');
                } else {
                    container.style.setProperty('right', rightVal, 'important');
                    container.style.setProperty('left', 'auto', 'important');
                }
                
                // Use MutationObserver to ensure styles persist if something tries to change them
                var observer = new MutationObserver(function(mutations) {
                    var cont = document.getElementById('fcw-widget-container');
                    if (cont) {
                        // Reapply if styles are missing
                        if (!cont.style.bottom || cont.style.bottom === '') {
                            cont.style.setProperty('bottom', bottomVal, 'important');
                        }
                        if (cont.style.position !== 'fixed') {
                            cont.style.setProperty('position', 'fixed', 'important');
                        }
                        if (self.position === 'left') {
                            if (!cont.style.left || cont.style.left === '') {
                                cont.style.setProperty('left', leftVal, 'important');
                            }
                            cont.style.setProperty('right', 'auto', 'important');
                        } else {
                            if (!cont.style.right || cont.style.right === '') {
                                cont.style.setProperty('right', rightVal, 'important');
                            }
                            cont.style.setProperty('left', 'auto', 'important');
                        }
                    }
                });
                
                observer.observe(container, {
                    attributes: true,
                    attributeFilter: ['style', 'class']
                });
                
                // Add slide animations
                this.items.forEach(function(item, index) {
                    setTimeout(function() {
                        self.addSlideAnimation(index);
                    }, index * 100);
                });
            }
        });
    }
    
    // Wait for DOM and Vue to be ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            // Wait a bit for Vue to load
            setTimeout(initWidget, 100);
        });
    } else {
        setTimeout(initWidget, 100);
    }
})();

