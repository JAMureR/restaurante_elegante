/**
 * Scripts interactivos del tema Restaurante Elegante.
 *
 * @package Restaurante_Elegante
 */

document.addEventListener( 'DOMContentLoaded', function() {

    // ==========================================
    // 1. BANNER DE COOKIES (RGPD)
    // ==========================================
    const cookieBanner = document.getElementById( 'nudo-cookie-banner' );
    const btnAcceptAll  = document.getElementById( 'nudo-cookie-accept-all' );
    const btnRejectAll  = document.getElementById( 'nudo-cookie-reject-all' );
    const btnConfigure  = document.getElementById( 'nudo-cookie-configure' );
    const btnSaveConfig = document.getElementById( 'nudo-cookie-save-config' );
    const configPanel   = document.getElementById( 'nudo-cookie-config-panel' );
    const openCookieSettings = document.getElementById( 'nudo-open-cookie-settings' );

    if ( cookieBanner ) {
        const consent = localStorage.getItem( 'nudo_cookies_consent' );

        // Mostrar banner si no hay consentimiento guardado
        if ( ! consent ) {
            cookieBanner.style.display = 'block';
        }

        // Aceptar todas las cookies
        if ( btnAcceptAll ) {
            btnAcceptAll.addEventListener( 'click', function() {
                saveConsent( true, true );
            } );
        }

        // Rechazar todas las cookies
        if ( btnRejectAll ) {
            btnRejectAll.addEventListener( 'click', function() {
                saveConsent( false, false );
            } );
        }

        // Mostrar panel de configuración
        if ( btnConfigure ) {
            btnConfigure.addEventListener( 'click', function() {
                configPanel.style.display = 'block';
                btnSaveConfig.style.display = 'inline-block';
                btnConfigure.style.display = 'none';
                btnAcceptAll.style.display = 'none';
                btnRejectAll.style.display = 'none';
            } );
        }

        // Guardar configuración personalizada
        if ( btnSaveConfig ) {
            btnSaveConfig.addEventListener( 'click', function() {
                const analytics = document.getElementById( 'nudo-cookie-analytics-chk' ).checked;
                const marketing = document.getElementById( 'nudo-cookie-marketing-chk' ).checked;
                saveConsent( analytics, marketing );
            } );
        }

        // Abrir configuración desde el footer
        if ( openCookieSettings ) {
            openCookieSettings.addEventListener( 'click', function( e ) {
                e.preventDefault();
                cookieBanner.style.display = 'block';
                configPanel.style.display = 'block';
                btnSaveConfig.style.display = 'inline-block';
                if ( btnConfigure ) btnConfigure.style.display = 'none';
                if ( btnAcceptAll ) btnAcceptAll.style.display = 'none';
                if ( btnRejectAll ) btnRejectAll.style.display = 'none';
            } );
        }

        function saveConsent( analytics, marketing ) {
            const consentData = {
                necessary: true,
                analytics: analytics,
                marketing: marketing,
                timestamp: new Date().getTime()
            };
            localStorage.setItem( 'nudo_cookies_consent', JSON.stringify( consentData ) );
            cookieBanner.style.display = 'none';
            
            // Recargar para aplicar cambios de scripts
            window.location.reload();
        }
    }


    // ==========================================
    // 2. LIGHTBOX NATIVO PARA GALERÍA
    // ==========================================
    const triggers = document.querySelectorAll( '.lightbox-trigger' );

    triggers.forEach( function( trigger ) {
        trigger.addEventListener( 'click', function( e ) {
            e.preventDefault();
            const imgSrc = this.getAttribute( 'href' );

            // Crear el modal del Lightbox
            const lightbox = document.createElement( 'div' );
            lightbox.id = 'nudo-lightbox';
            lightbox.style.position = 'fixed';
            lightbox.style.top = '0';
            lightbox.style.left = '0';
            lightbox.style.width = '100vw';
            lightbox.style.height = '100vh';
            lightbox.style.background = 'rgba(11, 11, 11, 0.95)';
            lightbox.style.display = 'flex';
            lightbox.style.alignItems = 'center';
            lightbox.style.justifyContent = 'center';
            lightbox.style.zIndex = '99999';
            lightbox.style.opacity = '0';
            lightbox.style.transition = 'opacity 0.4s ease';
            lightbox.style.cursor = 'zoom-out';

            // Crear la imagen dentro del modal
            const img = document.createElement( 'img' );
            img.src = imgSrc;
            img.style.maxWidth = '90%';
            img.style.maxHeight = '85%';
            img.style.border = '1px solid var(--color-border)';
            img.style.boxShadow = '0 10px 40px rgba(0,0,0,0.8)';
            img.style.transform = 'scale(0.95)';
            img.style.transition = 'transform 0.4s cubic-bezier(0.16, 1, 0.3, 1)';
            img.style.cursor = 'default';

            lightbox.appendChild( img );
            document.body.appendChild( lightbox );

            // Efecto fade-in progresivo
            setTimeout( function() {
                lightbox.style.opacity = '1';
                img.style.transform = 'scale(1)';
            }, 10 );

            // Cerrar al hacer clic en el fondo
            lightbox.addEventListener( 'click', function() {
                lightbox.style.opacity = '0';
                img.style.transform = 'scale(0.95)';
                setTimeout( function() {
                    lightbox.remove();
                }, 400 );
            } );

            // Evitar que el clic en la imagen cierre el lightbox
            img.addEventListener( 'click', function( event ) {
                event.stopPropagation();
            } );

            // Cerrar con la tecla Escape
            document.addEventListener( 'keydown', function escClose( event ) {
                if ( event.key === 'Escape' ) {
                    lightbox.click();
                    document.removeEventListener( 'keydown', escClose );
                }
            } );
        } );
    } );


    // ==========================================
    // 3. FORMULARIO DE RESERVAS (AJAX)
    // ==========================================
    const bookingForm = document.getElementById( 'nudo-booking-form' );
    const feedbackDiv = document.getElementById( 'nudo-booking-feedback' );

    if ( bookingForm ) {
        bookingForm.addEventListener( 'submit', function( e ) {
            e.preventDefault();

            // Ocultar feedback previo
            feedbackDiv.style.display = 'none';
            feedbackDiv.className = '';
            feedbackDiv.innerHTML = '';

            const submitBtn = bookingForm.querySelector( 'button[type="submit"]' );
            const originalBtnText = submitBtn.innerHTML;

            // Deshabilitar botón y mostrar estado de carga
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Procesando solicitud...';

            // Crear FormData con los campos del formulario
            const formData = new FormData( bookingForm );
            formData.append( 'action', 'nudo_submit_reserva' );
            formData.append( 'nonce', nudo_ajax_obj.nonce );

            // Realizar la petición POST AJAX nativa con Fetch
            fetch( nudo_ajax_obj.ajax_url, {
                method: 'POST',
                body: formData
            } )
            .then( function( response ) {
                if ( ! response.ok ) {
                    throw new Error( 'Error en la respuesta del servidor.' );
                }
                return response.json();
            } )
            .then( function( data ) {
                feedbackDiv.style.display = 'block';

                if ( data.success ) {
                    feedbackDiv.style.background = 'rgba(70, 180, 80, 0.15)';
                    feedbackDiv.style.border = '1px solid #46b450';
                    feedbackDiv.style.color = '#46b450';
                    feedbackDiv.innerHTML = data.data.message;

                    // Limpiar formulario tras éxito
                    bookingForm.reset();
                } else {
                    feedbackDiv.style.background = 'rgba(220, 50, 50, 0.15)';
                    feedbackDiv.style.border = '1px solid #dc3232';
                    feedbackDiv.style.color = '#dc3232';
                    feedbackDiv.innerHTML = data.data.message;
                }
            } )
            .catch( function( error ) {
                feedbackDiv.style.display = 'block';
                feedbackDiv.style.background = 'rgba(220, 50, 50, 0.15)';
                feedbackDiv.style.border = '1px solid #dc3232';
                feedbackDiv.style.color = '#dc3232';
                feedbackDiv.innerHTML = 'Ocurrió un error al enviar la solicitud. Por favor, inténtalo de nuevo.';
                console.error( error );
            } )
            .finally( function() {
                // Restaurar botón
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            } );
        } );
    }

    // 4. MENÚ MÓVIL RESPONSIVO (HAMBURGER)
    const menuToggle = document.getElementById( 'menu-toggle' );
    const siteHeader = document.getElementById( 'masthead' );

    if ( menuToggle && siteHeader ) {
        menuToggle.addEventListener( 'click', function( e ) {
            e.preventDefault();
            siteHeader.classList.toggle( 'toggled' );
            const expanded = siteHeader.classList.contains( 'toggled' ) ? 'true' : 'false';
            menuToggle.setAttribute( 'aria-expanded', expanded );
        } );

        // Cerrar el menú móvil al hacer clic en un enlace de navegación
        const navLinks = document.querySelectorAll( '.main-navigation a' );
        navLinks.forEach( function( link ) {
            link.addEventListener( 'click', function() {
                siteHeader.classList.remove( 'toggled' );
                menuToggle.setAttribute( 'aria-expanded', 'false' );
            } );
        } );
    }

} );
