<?php

declare(strict_types=1);

$mensajes = [
    [
        'nombre_completo' => 'Juan Pérez García',
        'correo'          => 'juan.perez@example.com',
        'asunto'          => 'Consulta sobre precios',
        'mensaje'         => 'Hola, me gustaría recibir información detallada sobre las tarifas de vuestros servicios.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'María López Fernández',
        'correo'          => 'maria.lopez@example.com',
        'asunto'          => 'Soporte técnico',
        'mensaje'         => 'Buenos días, no consigo acceder a mi cuenta desde ayer. ¿Podrían ayudarme?',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Carlos Ruiz Sánchez',
        'correo'          => 'carlos.ruiz@example.com',
        'asunto'          => 'Solicitud de presupuesto',
        'mensaje'         => 'Necesito un presupuesto para el desarrollo de una tienda online. Quedo a la espera.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Ana Martínez Gómez',
        'correo'          => 'ana.martinez@example.com',
        'asunto'          => 'Error en el formulario',
        'mensaje'         => 'Hola, al enviar el formulario de contacto recibo un error 500. ¿A quién puedo reportarlo?',
        'visto' => true
    ],
    [
        'nombre_completo' => 'David Álvarez Torres',
        'correo'          => 'david.alvarez@example.com',
        'asunto'          => 'Propuesta de colaboración',
        'mensaje'         => 'Estimados, me gustaría explorar posibles sinergias comerciales entre nuestras empresas.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Laura Romero Navarro',
        'correo'          => 'laura.romero@example.com',
        'asunto'          => 'Duda sobre facturación',
        'mensaje'         => 'Buenas tardes, necesito una copia de la factura del mes pasado. Gracias.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Javier Domínguez Flores',
        'correo'          => 'javier.dominguez@example.com',
        'asunto'          => 'Sugerencia de mejora',
        'mensaje'         => 'Os sugiero añadir un modo oscuro en la web, sería muy útil para muchos usuarios.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Elena Jiménez Muñoz',
        'correo'          => 'elena.jimenez@example.com',
        'asunto'          => 'Cancelación de suscripción',
        'mensaje'         => 'Por favor, den de baja mi suscripción al boletín mensual. Gracias.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Miguel Ortega Castro',
        'correo'          => 'miguel.ortega@example.com',
        'asunto'          => 'Consulta sobre disponibilidad',
        'mensaje'         => 'Hola, ¿tienen disponibilidad para una sesión formativa la próxima semana?',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Carmen Delgado Iglesias',
        'correo'          => 'carmen.delgado@example.com',
        'asunto'          => 'Agradecimiento',
        'mensaje'         => 'Quería darles las gracias por la atención recibida, fue excelente.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Francisco Rubio Molina',
        'correo'          => 'francisco.rubio@example.com',
        'asunto'          => 'Reclamación',
        'mensaje'         => 'El producto recibido no coincide con el descrito en la web. Solicito una solución.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Isabel Medina Garrido',
        'correo'          => 'isabel.medina@example.com',
        'asunto'          => 'Información sobre productos',
        'mensaje'         => 'Me gustaría conocer el catálogo completo de productos disponibles.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Alejandro Herrera Peña',
        'correo'          => 'alejandro.herrera@example.com',
        'asunto'          => 'Cambio de dirección',
        'mensaje'         => 'Necesito actualizar la dirección de envío de mi último pedido. Gracias.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Pilar Pascual Vega',
        'correo'          => 'pilar.pascual@example.com',
        'asunto'          => 'Devolución de producto',
        'mensaje'         => 'Quisiera iniciar el proceso de devolución de un artículo comprado el día 15.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Daniel Serrano Blanco',
        'correo'          => 'daniel.serrano@example.com',
        'asunto'          => 'Consulta técnica',
        'mensaje'         => '¿Es compatible vuestro software con la última versión de Windows?',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Lucía Prieto Marín',
        'correo'          => 'lucia.prieto@example.com',
        'asunto'          => 'Solicitud de demo',
        'mensaje'         => 'Hola, me gustaría solicitar una demostración del producto. ¿Cuándo sería posible?',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Pablo Miranda Lorenzo',
        'correo'          => 'pablo.miranda@example.com',
        'asunto'          => 'Problema con el pago',
        'mensaje'         => 'He intentado realizar un pago y la tarjeta ha sido rechazada sin motivo aparente.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Marta Guerrero Ramos',
        'correo'          => 'marta.guerrero@example.com',
        'asunto'          => 'Alta como colaborador',
        'mensaje'         => 'Me gustaría formar parte de su red de colaboradores. Adjunto mi CV.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Álvaro Núñez Santos',
        'correo'          => 'alvaro.nunez@example.com',
        'asunto'          => 'Consulta sobre envíos',
        'mensaje'         => '¿Realizan envíos internacionales? En caso afirmativo, ¿a qué países?',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Sara Sanz Vidal',
        'correo'          => 'sara.sanz@example.com',
        'asunto'          => 'Petición de cita',
        'mensaje'         => 'Buenos días, quisiera solicitar una cita para la próxima semana. Gracias.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Diego Campos Luna',
        'correo'          => 'diego.campos@example.com',
        'asunto'          => 'Oferta de empleo',
        'mensaje'         => 'Les escribo para postularme a la vacante publicada en su portal de empleo.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Raquel Vargas Fuentes',
        'correo'          => 'raquel.vargas@example.com',
        'asunto'          => 'Consulta legal',
        'mensaje'         => 'Necesito aclarar algunos términos de los avisos legales de su web.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Sergio Cortés Moreno',
        'correo'          => 'sergio.cortes@example.com',
        'asunto'          => 'Feedback del servicio',
        'mensaje'         => 'Quiero compartir mi experiencia con el servicio contratado la semana pasada.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Natalia Blanco Ortiz',
        'correo'          => 'natalia.blanco@example.com',
        'asunto'          => 'Problema con la web',
        'mensaje'         => 'La página principal no carga correctamente en móviles Android. Saludos.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Andrés Marín Silva',
        'correo'          => 'andres.marin@example.com',
        'asunto'          => 'Solicitud de certificado',
        'mensaje'         => 'Necesito un certificado oficial de asistencia al curso realizado.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Patricia Castro Ramos',
        'correo'          => 'patricia.castro@example.com',
        'asunto'          => 'Información sobre cursos',
        'mensaje'         => '¿Cuándo comienzan las inscripciones para los cursos de otoño?',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Roberto Iglesias Díaz',
        'correo'          => 'roberto.iglesias@example.com',
        'asunto'          => 'Error en la facturación',
        'mensaje'         => 'El importe cobrado no coincide con el precio acordado. Revisen por favor.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Silvia Molina Herrera',
        'correo'          => 'silvia.molina@example.com',
        'asunto'          => 'Consulta sobre garantías',
        'mensaje'         => 'Quisiera conocer las condiciones de garantía de vuestros productos.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Fernando Peña Rubio',
        'correo'          => 'fernando.pena@example.com',
        'asunto'          => 'Actualización de datos',
        'mensaje'         => 'He cambiado de correo electrónico y necesito actualizarlo en mi perfil.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Beatriz Vega Pascual',
        'correo'          => 'beatriz.vega@example.com',
        'asunto'          => 'Consulta sobre stock',
        'mensaje'         => '¿Tienen disponible el modelo X-200? Lo necesito con urgencia.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Ricardo Serrano Prieto',
        'correo'          => 'ricardo.serrano@example.com',
        'asunto'          => 'Solicitud de catálogo',
        'mensaje'         => 'Por favor, envíenme el catálogo actualizado en formato PDF. Gracias.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Irene Blanco Marín',
        'correo'          => 'irene.blanco@example.com',
        'asunto'          => 'Duda sobre el registro',
        'mensaje'         => 'No me llega el correo de confirmación tras registrarme en la web.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Manuel Miranda Lorenzo',
        'correo'          => 'manuel.miranda@example.com',
        'asunto'          => 'Propuesta comercial',
        'mensaje'         => 'Les contacto para presentarles una propuesta comercial que puede interesarles.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Clara Guerrero Ramos',
        'correo'          => 'clara.guerrero@example.com',
        'asunto'          => 'Consulta sobre plazos',
        'mensaje'         => '¿Cuál es el plazo estimado de entrega para pedidos nacionales?',
        'visto' => true
    ],
    [
        'nombre_completo' => 'José Núñez Santos',
        'correo'          => 'jose.nunez@example.com',
        'asunto'          => 'Sugerencia',
        'mensaje'         => 'Sería interesante añadir una sección de preguntas frecuentes en la web.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Victoria Sanz Vidal',
        'correo'          => 'victoria.sanz@example.com',
        'asunto'          => 'Problema de acceso',
        'mensaje'         => 'He olvidado mi contraseña y no recibo el enlace de restablecimiento.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Antonio Campos Luna',
        'correo'          => 'antonio.campos@example.com',
        'asunto'          => 'Consulta sobre eventos',
        'mensaje'         => '¿Tienen previsto organizar algún evento presencial este trimestre?',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Rocío Vargas Fuentes',
        'correo'          => 'rocio.vargas@example.com',
        'asunto'          => 'Información sobre becas',
        'mensaje'         => 'Me gustaría conocer los requisitos para solicitar una de sus becas.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Guillermo Cortés Moreno',
        'correo'          => 'guillermo.cortes@example.com',
        'asunto'          => 'Aviso de incidencia',
        'mensaje'         => 'He detectado un enlace roto en la sección de noticias. Un saludo.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Andrea Blanco Ortiz',
        'correo'          => 'andrea.blanco@example.com',
        'asunto'          => 'Solicitud de información',
        'mensaje'         => 'Necesito información detallada sobre vuestro plan premium. Gracias.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Héctor Marín Silva',
        'correo'          => 'hector.marin@example.com',
        'asunto'          => 'Consulta sobre compatibilidad',
        'mensaje'         => '¿El producto es compatible con macOS Ventura? Gracias por la respuesta.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Paula Castro Ramos',
        'correo'          => 'paula.castro@example.com',
        'asunto'          => 'Reclamación de pedido',
        'mensaje'         => 'Mi pedido aún no ha llegado y ya ha superado el plazo de entrega.',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Alberto Iglesias Díaz',
        'correo'          => 'alberto.iglesias@example.com',
        'asunto'          => 'Consulta sobre descuentos',
        'mensaje'         => '¿Ofrecen descuentos por volumen para pedidos empresariales?',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Cristina Molina Herrera',
        'correo'          => 'cristina.molina@example.com',
        'asunto'          => 'Solicitud de factura',
        'mensaje'         => 'Solicito la factura correspondiente a mi compra del día 20. Gracias.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Ramón Peña Rubio',
        'correo'          => 'ramon.pena@example.com',
        'asunto'          => 'Consulta sobre el servicio',
        'mensaje'         => '¿Incluyen soporte técnico 24/7 con la contratación del plan básico?',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Mónica Vega Pascual',
        'correo'          => 'monica.vega@example.com',
        'asunto'          => 'Agradecimiento',
        'mensaje'         => 'Muchas gracias por resolver mi incidencia tan rápidamente. Un saludo.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Víctor Serrano Prieto',
        'correo'          => 'victor.serrano@example.com',
        'asunto'          => 'Información sobre talleres',
        'mensaje'         => 'Me interesa asistir al taller de diseño web. ¿Cuándo es el próximo?',
        'visto' => false
    ],
    [
        'nombre_completo' => 'Sonia Blanco Marín',
        'correo'          => 'sonia.blanco@example.com',
        'asunto'          => 'Consulta sobre devoluciones',
        'mensaje'         => '¿Cuál es el plazo máximo para solicitar una devolución? Gracias.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Eduardo Miranda Lorenzo',
        'correo'          => 'eduardo.miranda@example.com',
        'asunto'          => 'Propuesta de patrocinio',
        'mensaje'         => 'Les escribo para presentar una propuesta de patrocinio para su próximo evento.',
        'visto' => true
    ],
    [
        'nombre_completo' => 'Teresa Guerrero Ramos',
        'correo'          => 'teresa.guerrero@example.com',
        'asunto'          => 'Consulta general',
        'mensaje'         => 'Buenas tardes, quisiera hacer una consulta sobre sus horarios de atención.',
        'visto' => false
    ],
];