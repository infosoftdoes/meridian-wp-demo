<?php
/**
 * Spanish demo content: every seeded page and Análisis post. Formal "usted", neutral Spanish.
 *
 * Links come from $url( seed key ), so every internal link points at the Spanish permalink.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Spanish pages and posts.
 *
 * @param callable $url  Seed key => permalink in this language.
 * @param array    $img  Image name => attachment ID (0 when missing).
 * @param int      $form The Spanish contact form ID.
 * @return array{pages: array, posts: array}
 */
function meridian_content_es( callable $url, array $img, int $form ): array {
	$contact_band = fn( string $heading, string $intro ) => meridian_seed_block(
		'contact',
		array(
			'heading'      => $heading,
			'intro'        => $intro,
			'form'         => (string) $form,
			'show_details' => 1,
		)
	);
	$talk = meridian_seed_link( 'Hable con un socio', $url( 'contact' ) );

	$pages = array();

	$pages['home'] = array(
		'title'   => 'Inicio',
		'slug'    => 'inicio',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'      => 'dark',
					'eyebrow'    => 'Asesoría fiscal, de riesgos y cumplimiento en Chicago desde 2009',
					'heading'    => 'Asesoría fiscal y de cumplimiento que resiste una revisión',
					'intro'      => 'Planificamos y presentamos impuestos, revisamos controles y preparamos a empresas privadas de salud y manufactura para las revisiones que exigen sus bancos y reguladores.',
					'primary'    => $talk,
					'secondary'  => meridian_seed_link( 'Conozca nuestros servicios', $url( 'services' ) ),
					'background' => $img['chicago-lakefront'],
				)
			),
			meridian_seed_block(
				'stats',
				array(
					'stats' => array(
						array( 'figure' => '280', 'label' => 'Clientes atendidos cada año' ),
						array( 'figure' => 'US$61', 'label' => 'Millones en créditos por investigación obtenidos para clientes desde 2015' ),
						array( 'figure' => '31', 'label' => 'Estados en los que declaran nuestros clientes' ),
						array( 'figure' => '96%', 'label' => 'De los clientes renuevan con nosotros cada año' ),
					),
				)
			),
			meridian_seed_block(
				'card-grid',
				array(
					'heading' => 'Dos especialidades, dos sectores',
					'intro'   => 'Nos mantenemos enfocados a propósito. Cada socio lleva al menos diez años en una de estas cuatro áreas, de modo que usted recibe respuestas en la primera reunión y no un memorando tres semanas después.',
					'cards'   => array(
						array(
							'image' => $img['tax-review'],
							'title' => 'Asesoría fiscal',
							'text'  => 'Planificación federal y en varios estados, créditos por investigación, impuesto sobre las ventas y apoyo cuando el IRS o un estado le envía una carta.',
							'link'  => meridian_seed_link( 'Asesoría fiscal', $url( 'service-tax' ) ),
						),
						array(
							'image' => $img['compliance-document'],
							'title' => 'Riesgo y cumplimiento',
							'text'  => 'Controles internos, preparación para SOC 2, análisis de riesgos HIPAA y auditoría interna subcontratada, a la medida de una empresa sin un gran departamento de auditoría.',
							'link'  => meridian_seed_link( 'Riesgo y cumplimiento', $url( 'service-risk' ) ),
						),
						array(
							'image' => $img['hospital-corridor'],
							'title' => 'Salud',
							'text'  => 'Grupos médicos, centros de cirugía ambulatoria, salud conductual y agencias de atención domiciliaria, además de las empresas de facturación que les dan servicio.',
							'link'  => meridian_seed_link( 'Salud', $url( 'industry-health' ) ),
						),
						array(
							'image' => $img['factory-robotics'],
							'title' => 'Manufactura',
							'text'  => 'Fabricantes familiares o respaldados por capital privado en metalmecánica, plásticos, alimentos y componentes industriales.',
							'link'  => meridian_seed_link( 'Manufactura', $url( 'industry-mfg' ) ),
						),
					),
				)
			),
			meridian_seed_block(
				'text-image',
				array(
					'heading'    => 'El socio que usted conoce es el que hace el trabajo',
					'body'       => '<p>Muchas firmas de nuestro tamaño ganan el cliente con un socio y entregan el trabajo con un asociado recién contratado. Nosotros no. Cada encargo lo dirige uno de nuestros once socios, con el apoyo de un gerente sénior que lleva años trabajando con empresas como la suya.</p><p>Usted recibe honorarios fijos por etapa, un equipo con nombre y apellido y un breve informe escrito cada dos semanas. Si surge una duda en abril, llama a alguien que ya conoce su negocio.</p>',
					'image'      => $img['team-meeting'],
					'image_side' => 'right',
					'button'     => meridian_seed_link( 'Conozca la firma', $url( 'about' ) ),
				)
			),
			meridian_seed_block(
				'steps',
				array(
					'heading' => 'Cómo funciona un primer encargo',
					'intro'   => 'La mayoría de los clientes nuevos empieza con una revisión de honorarios fijos. Dura de cuatro a seis semanas y le indica qué corregir primero.',
					'steps'   => array(
						array( 'title' => 'Primera conversación', 'text' => 'Un socio dedica una hora a su director financiero o contralor, sin costo, para entender el negocio y el plazo que enfrenta.' ),
						array( 'title' => 'Revisión', 'text' => 'Analizamos tres años de declaraciones, la estructura societaria y los controles actuales, y entrevistamos a quienes los aplican.' ),
						array( 'title' => 'Hallazgos', 'text' => 'Recibe por escrito una lista de riesgos y oportunidades, cada uno con un valor estimado y el esfuerzo necesario para actuar.' ),
						array( 'title' => 'Trabajo continuo', 'text' => 'Usted decide qué asumimos. Muchos clientes nos mantienen para el cumplimiento y la planificación anual; otros ejecutan el plan por su cuenta.' ),
					),
				)
			),
			meridian_seed_block(
				'testimonial',
				array(
					'quote'   => 'Meridian encontró 1,4 millones de dólares en créditos por investigación que nunca habíamos reclamado y corrigió nuestro proceso de impuesto sobre las ventas para dejar de pagarlo en equipos exentos. Explicó cada cifra a nuestra junta directiva con total claridad.',
					'name'    => 'Karen Holloway',
					'role'    => 'Directora financiera',
					'company' => 'Bellwood Precision Components',
				)
			),
			$contact_band( 'Cuéntenos en qué está trabajando', 'Un socio lee cada consulta y responde en un día hábil. Si tiene una fecha límite de presentación o de auditoría, indíquela para planificar en torno a ella.' ),
		),
	);

	$pages['services'] = array(
		'title'   => 'Servicios',
		'slug'    => 'servicios',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'      => 'dark',
					'eyebrow'    => 'Servicios',
					'heading'    => 'Asesoría fiscal, riesgo y cumplimiento',
					'intro'      => 'Dos especialidades que trabajan juntas, para que sus posiciones fiscales y sus controles se respalden mutuamente.',
					'primary'    => $talk,
					'background' => $img['conference-room'],
				)
			),
			meridian_seed_block(
				'card-grid',
				array(
					'heading' => 'Nuestras especialidades',
					'intro'   => 'Cada especialidad tiene sus propios socios y su propio equipo. Los clientes que usan ambas tienen un solo responsable y una sola factura.',
					'cards'   => array(
						array(
							'image' => $img['tax-review'],
							'icon'  => 'document',
							'title' => 'Asesoría fiscal',
							'text'  => 'Planificación y cumplimiento para sociedades y sus propietarios: declaraciones federales y estatales, créditos por investigación, impuesto sobre las ventas, estructura societaria y auditorías del IRS.',
							'link'  => meridian_seed_link( 'Ver asesoría fiscal', $url( 'service-tax' ) ),
						),
						array(
							'image' => $img['compliance-document'],
							'icon'  => 'shield',
							'title' => 'Riesgo y cumplimiento',
							'text'  => 'Controles que satisfacen a bancos, fondos de capital privado y reguladores: diseño y prueba de controles, preparación para SOC 2, análisis de riesgos HIPAA y auditoría interna subcontratada.',
							'link'  => meridian_seed_link( 'Ver riesgo y cumplimiento', $url( 'service-risk' ) ),
						),
					),
				)
			),
			meridian_seed_block(
				'steps',
				array(
					'heading' => 'Cómo definimos el alcance y los honorarios',
					'intro'   => 'Sin sorpresas por horas. Cada etapa tiene honorarios fijos acordados antes de empezar.',
					'steps'   => array(
						array( 'title' => 'Llamada', 'text' => 'Una hora con un socio, sin costo, para acordar la pregunta que vamos a responder y el plazo.' ),
						array( 'title' => 'Propuesta', 'text' => 'En cinco días hábiles recibe por escrito el alcance, el equipo, el calendario y los honorarios fijos de cada etapa.' ),
						array( 'title' => 'Ejecución', 'text' => 'El trabajo empieza con una reunión inicial y una lista de documentos. Cada dos semanas recibe un informe por escrito.' ),
						array( 'title' => 'Cierre', 'text' => 'Repasamos los resultados con su equipo, entregamos todos los papeles de trabajo y acordamos los siguientes pasos, si los hay.' ),
					),
				)
			),
			meridian_seed_block(
				'faq',
				array(
					'heading' => 'Preguntas frecuentes sobre cómo trabajamos',
					'intro'   => '',
					'items'   => array(
						array( 'question' => '¿Con qué tamaño de empresa trabajan?', 'answer' => '<p>La mayoría de nuestros clientes son empresas privadas con ingresos de entre 20 y 500 millones de dólares y de 50 a 2.000 empleados. También asesoramos a sus propietarios en su planificación fiscal personal y familiar.</p>' ),
						array( 'question' => '¿Son una firma de contadores públicos certificados?', 'answer' => '<p>Sí. Meridian Advisory es una firma de CPA con licencia en Illinois, y nuestros socios tienen licencia en Illinois, Indiana y Wisconsin. Varios cuentan además con las certificaciones CISA o CIA para trabajos de control y auditoría.</p>' ),
						array( 'question' => '¿Auditan estados financieros?', 'answer' => '<p>No. No emitimos opiniones de auditoría, lo que nos permite asesorarle en impuestos y controles sin las restricciones de independencia que tiene su auditor. Coordinamos de cerca con su firma de auditoría.</p>' ),
						array( 'question' => '¿Con qué rapidez pueden empezar?', 'answer' => '<p>La primera conversación suele poder hacerse en la misma semana. La revisión empieza normalmente dos o tres semanas después de firmar la propuesta. Si tiene una notificación del IRS con un plazo corto, <a href="' . esc_url( $url( 'contact' ) ) . '">indíquenos la fecha</a> y empezaremos antes.</p>' ),
					),
				)
			),
			$contact_band( '¿No sabe qué especialidad necesita?', 'Describa el problema en pocas líneas. Un socio le dirá quién debería revisarlo, aunque la respuesta sea otra firma.' ),
		),
	);

	$pages['service-tax'] = array(
		'title'   => 'Asesoría fiscal',
		'slug'    => 'asesoria-fiscal',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'   => 'dark',
					'eyebrow' => 'Asesoría fiscal',
					'heading' => 'Pague lo que debe. Reclame lo que le corresponde.',
					'intro'   => 'Planificación y cumplimiento para empresas privadas y sus propietarios, desde la declaración federal hasta el impuesto sobre las ventas en un estado donde acaba de contratar a un vendedor.',
					'primary' => meridian_seed_link( 'Solicite una propuesta', $url( 'contact' ) ),
				)
			),
			meridian_seed_block(
				'text-image',
				array(
					'heading'    => 'Qué incluye el trabajo',
					'body'       => '<p>La mayoría de nuestros clientes fiscales llega con una sola pregunta, como un crédito sin reclamar o una carta de un estado, y se queda porque encontramos las tres siguientes. Un año típico incluye:</p><ul><li>Declaraciones federales y estatales para sociedades C, sociedades S y sociedades de personas</li><li>Estudios del crédito por investigación y desarrollo, con la documentación que espera un auditor del IRS</li><li>Análisis de nexo, impuesto sobre las ventas y el uso, y acuerdos de divulgación voluntaria</li><li>Estructura societaria para adquisiciones, reorganizaciones y sucesión</li><li>Apoyo en la provisión del impuesto sobre la renta para empresas auditadas</li><li>Representación ante auditorías del IRS y de los estados</li></ul>',
					'image'      => $img['tax-review'],
					'image_side' => 'right',
					'button'     => meridian_seed_link( 'Lea nuestras notas fiscales', $url( 'insights' ) ),
				)
			),
			meridian_seed_block(
				'stats',
				array(
					'stats' => array(
						array( 'figure' => '1.100', 'label' => 'Declaraciones federales y estatales presentadas cada año' ),
						array( 'figure' => 'US$61', 'label' => 'Millones en créditos por investigación reclamados desde 2015' ),
						array( 'figure' => '31', 'label' => 'Estados en los que declaran nuestros clientes' ),
						array( 'figure' => '210', 'label' => 'Estudios de créditos por investigación realizados desde 2015' ),
					),
				)
			),
			meridian_seed_block(
				'steps',
				array(
					'heading' => 'Cómo funciona un encargo fiscal',
					'intro'   => 'El primer año requiere el mayor esfuerzo. Después, la planificación y las declaraciones siguen un calendario que usted conoce con un año de antelación.',
					'steps'   => array(
						array( 'title' => 'Punto de partida', 'text' => 'Revisamos tres años de declaraciones, su estructura societaria y dónde tiene personal, bienes y ventas.' ),
						array( 'title' => 'Plan', 'text' => 'Recibe una lista priorizada de riesgos y oportunidades, cada uno con su valor estimado y el trabajo necesario.' ),
						array( 'title' => 'Declaración', 'text' => 'Preparamos y presentamos las declaraciones, corregimos años anteriores cuando conviene y guardamos el respaldo en una carpeta compartida.' ),
						array( 'title' => 'Revisión trimestral', 'text' => 'Cada trimestre revisamos pagos estimados, estados nuevos y operaciones nuevas, para que nada espere hasta marzo.' ),
					),
				)
			),
			meridian_seed_block(
				'faq',
				array(
					'heading' => 'Preguntas sobre la asesoría fiscal',
					'intro'   => 'Si su pregunta no aparece aquí, consulte directamente a un socio.',
					'items'   => array(
						array( 'question' => '¿Preparan declaraciones o solo asesoran?', 'answer' => '<p>Ambas cosas. La mayoría de los clientes nos encarga sus declaraciones federales y estatales, porque la planificación funciona mejor cuando el mismo equipo presenta el resultado. Otros mantienen a su preparador actual y nos encargan la planificación, los créditos y las auditorías.</p>' ),
						array( 'question' => '¿Todavía podemos reclamar créditos por investigación de años anteriores?', 'answer' => '<p>Por lo general, sí. Una solicitud de reembolso suele poder presentarse dentro de los tres años siguientes a la fecha de la declaración. Revisamos primero los años abiertos y le decimos cuánto podría valer el reclamo antes de que usted se comprometa con un estudio completo.</p>' ),
						array( 'question' => 'Acabamos de recibir una notificación de un estado. ¿Qué hacemos?', 'answer' => '<p>No la ignore y no la pague antes de que alguien la lea. Muchas notificaciones se basan en estimaciones y pueden reducirse. Envíenos una copia con la fecha de respuesta y un gerente le llamará el mismo día.</p>' ),
						array( 'question' => '¿Tenemos que declarar en todos los estados donde vendemos?', 'answer' => '<p>No siempre. Desde 2018, la mayoría de los estados puede exigir la recaudación del impuesto sobre las ventas cuando sus ventas en el estado superan un umbral, a menudo 100.000 dólares al año, aunque usted no tenga oficina allí. Las reglas del impuesto sobre la renta son distintas. Un análisis de nexo indica dónde debe declarar y dónde puede dejar de hacerlo con seguridad.</p>' ),
						array( 'question' => '¿Cómo se fijan los honorarios de un estudio de créditos por investigación?', 'answer' => '<p>Proponemos honorarios fijos tras una llamada inicial sin costo. No trabajamos con honorarios condicionados al resultado, porque vincular el cobro al tamaño del crédito crea el incentivo equivocado si el reclamo es objeto de una auditoría.</p>' ),
					),
				)
			),
			$contact_band( 'Empiece por sus tres últimas declaraciones', 'Indíquenos qué tipo de entidad es y dónde opera. Un socio fiscal le dirá por dónde empezaríamos.' ),
		),
	);

	$pages['service-risk'] = array(
		'title'   => 'Riesgo y cumplimiento',
		'slug'    => 'riesgo-y-cumplimiento',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'   => 'dark',
					'eyebrow' => 'Riesgo y cumplimiento',
					'heading' => 'Controles que superan la primera revisión',
					'intro'   => 'Diseñamos y probamos controles para empresas que han superado los procesos informales pero no necesitan un gran departamento de auditoría interna.',
					'primary' => meridian_seed_link( 'Solicite una propuesta', $url( 'contact' ) ),
				)
			),
			meridian_seed_block(
				'text-image',
				array(
					'heading'    => 'Qué incluye el trabajo',
					'body'       => '<p>Nuestros clientes de riesgo y cumplimiento suelen llamarnos cuando alguien de fuera pide pruebas: un banco antes de una refinanciación, un comprador durante la revisión previa a una adquisición, un sistema hospitalario antes de firmar un contrato. Les ayudamos con:</p><ul><li>Diseño, documentación y prueba de controles internos</li><li>Preparación para SOC 2 en empresas de facturación, software y servicios de datos</li><li>Análisis de riesgos de seguridad HIPAA y planes de corrección</li><li>Revisión de programas de cumplimiento según la guía general de la OIG</li><li>Preparación para CMMC en fabricantes de la cadena de suministro de defensa</li><li>Auditoría interna subcontratada o compartida</li></ul>',
					'image'      => $img['compliance-document'],
					'image_side' => 'left',
					'button'     => meridian_seed_link( 'Vea los sectores que atendemos', $url( 'industries' ) ),
				)
			),
			meridian_seed_block(
				'stats',
				array(
					'stats' => array(
						array( 'figure' => '140', 'label' => 'Revisiones de control completadas desde 2019' ),
						array( 'figure' => '38', 'label' => 'Clientes acompañados en su primer informe SOC 2' ),
						array( 'figure' => '5', 'label' => 'Meses, en promedio, hasta un informe SOC 2 Tipo 1' ),
						array( 'figure' => '12', 'label' => 'Empresas en las que dirigimos la auditoría interna' ),
					),
				)
			),
			meridian_seed_block(
				'steps',
				array(
					'heading' => 'Cómo funciona un encargo de controles',
					'intro'   => 'Un proyecto de preparación suele durar de doce a veinte semanas, según cuánto esté ya documentado.',
					'steps'   => array(
						array( 'title' => 'Evaluación', 'text' => 'Entrevistamos a los responsables de cada proceso, recorremos los sistemas clave y comparamos lo que ocurre hoy con lo que exige el marco.' ),
						array( 'title' => 'Diseño', 'text' => 'Redactamos con usted los controles y políticas que faltan, a la medida de su equipo y no copiados de una empresa más grande.' ),
						array( 'title' => 'Prueba', 'text' => 'Probamos cada control como lo haría un examinador, con muestras, y corregimos lo que falla antes de que lo vea alguien de fuera.' ),
						array( 'title' => 'Informe', 'text' => 'Recibe un informe de hallazgos para la dirección y la junta directiva, y informamos a la firma examinadora si participa alguna.' ),
					),
				)
			),
			meridian_seed_block(
				'faq',
				array(
					'heading' => 'Preguntas sobre riesgo y cumplimiento',
					'intro'   => '',
					'items'   => array(
						array( 'question' => '¿Un informe SOC 2 es lo mismo que una auditoría?', 'answer' => '<p>No. Un informe SOC 2 es el examen que hace una firma de CPA independiente de los controles sobre un servicio que usted presta, medidos según los Trust Services Criteria. No dice nada sobre sus estados financieros. Sus clientes lo piden porque muestra cómo protege sus datos.</p>' ),
						array( 'question' => '¿Pueden emitir nuestro informe SOC 2?', 'answer' => '<p>No, y es a propósito. Le preparamos para el examen y trabajamos junto a la firma que emite el informe, lo que mantiene la independencia del examen. Podemos presentarle firmas con las que hemos trabajado.</p>' ),
						array( 'question' => '¿Cada cuánto debemos actualizar el análisis de riesgos HIPAA?', 'answer' => '<p>La Regla de Seguridad exige un análisis de riesgos preciso y completo que se mantenga actualizado. La mayoría de nuestros clientes de salud lo repite cada año, y también después de un cambio importante, como un nuevo sistema de historia clínica electrónica o una adquisición.</p>' ),
						array( 'question' => 'Somos una empresa pequeña. ¿Vale la pena la auditoría interna?', 'answer' => '<p>Un departamento completo rara vez compensa. Muchos clientes nos contratan de cuarenta a ochenta horas por trimestre, dedicadas a las dos o tres áreas que más preocupan a su junta directiva o a su banco.</p>' ),
					),
				)
			),
			$contact_band( '¿Tiene un plazo de un banco o de un cliente?', 'Díganos quién pide las pruebas y para cuándo. Le diremos con franqueza si la fecha es realista.' ),
		),
	);

	$pages['industries'] = array(
		'title'   => 'Sectores',
		'slug'    => 'sectores',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'   => 'dark',
					'eyebrow' => 'Sectores',
					'heading' => 'Dos sectores que conocemos a fondo',
					'intro'   => 'Los prestadores de salud y los fabricantes son ocho de cada diez clientes. Conocer sus normas y sistemas significa menos tiempo explicando y más tiempo resolviendo.',
					'primary' => $talk,
				)
			),
			meridian_seed_block(
				'card-grid',
				array(
					'heading' => 'Dónde trabajamos',
					'intro'   => '',
					'cards'   => array(
						array(
							'image' => $img['hospital-corridor'],
							'title' => 'Salud',
							'text'  => 'Grupos médicos, centros de cirugía ambulatoria, prestadores de salud conductual, agencias de atención domiciliaria y empresas de facturación médica. Unos 110 clientes.',
							'link'  => meridian_seed_link( 'Salud', $url( 'industry-health' ) ),
						),
						array(
							'image' => $img['factory-robotics'],
							'title' => 'Manufactura',
							'text'  => 'Metalmecánica, plásticos, alimentos y componentes industriales, desde plantas familiares hasta plataformas de capital privado. Unos 115 clientes.',
							'link'  => meridian_seed_link( 'Manufactura', $url( 'industry-mfg' ) ),
						),
					),
				)
			),
			meridian_seed_block(
				'text-image',
				array(
					'heading'    => 'Por qué nos mantenemos enfocados',
					'body'       => '<p>Una firma generalista aprende su sector a costa de su tiempo. Elegimos dos sectores en 2009 y no hemos añadido un tercero, porque la profundidad es lo que nuestros clientes valoran.</p><p>El resto de nuestros clientes son distribuidores, empresas de logística y despachos profesionales con los mismos problemas: impuestos en varios estados, informes para el banco y controles que deben funcionar con un equipo financiero pequeño.</p>',
					'image'      => $img['conference-room'],
					'image_side' => 'right',
					'button'     => meridian_seed_link( 'Conozca la firma', $url( 'about' ) ),
				)
			),
			$contact_band( 'Háblenos de su empresa', 'Indíquenos su sector, su tamaño y el motivo de su consulta. Le responderá un socio que conoce su sector.' ),
		),
	);

	$pages['industry-health'] = array(
		'title'   => 'Salud',
		'slug'    => 'salud',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'      => 'dark',
					'eyebrow'    => 'Salud',
					'heading'    => 'Impuestos y cumplimiento para prestadores de salud',
					'intro'      => 'Auditorías de aseguradoras, normas de privacidad y estructuras de propiedad que pocos asesores generales conocen. Nosotros las vemos cada semana.',
					'primary'    => meridian_seed_link( 'Hable con nuestro equipo de salud', $url( 'contact' ) ),
					'background' => $img['hospital-corridor'],
				)
			),
			meridian_seed_block(
				'card-grid',
				array(
					'heading' => 'Dónde más ayudamos a nuestros clientes de salud',
					'intro'   => 'Estas cuatro solicitudes forman la mayor parte de nuestro trabajo en salud.',
					'cards'   => array(
						array( 'icon' => 'shield', 'title' => 'Análisis de riesgos de seguridad HIPAA', 'text' => 'Un análisis que abarca todos los sistemas con datos de pacientes, con un plan de corrección que su equipo de TI puede completar.', 'link' => meridian_seed_link( 'Riesgo y cumplimiento', $url( 'service-risk' ) ) ),
						array( 'icon' => 'document', 'title' => 'Revisión del programa de cumplimiento', 'text' => 'Una revisión de su programa frente a la guía de la OIG, con un informe para la junta directiva y un plan de trabajo de doce meses.', 'link' => meridian_seed_link( 'Riesgo y cumplimiento', $url( 'service-risk' ) ) ),
						array( 'icon' => 'scale', 'title' => 'Planificación fiscal de la práctica y sus socios', 'text' => 'Estructura societaria, declaraciones en varios estados por telemedicina y remuneración de los médicos propietarios.', 'link' => meridian_seed_link( 'Asesoría fiscal', $url( 'service-tax' ) ) ),
						array( 'icon' => 'chart', 'title' => 'Controles del ciclo de ingresos', 'text' => 'Controles sobre el registro de cargos, la aplicación de pagos y los reembolsos, las áreas que aseguradoras y compradores revisan primero.', 'link' => meridian_seed_link( 'Riesgo y cumplimiento', $url( 'service-risk' ) ) ),
					),
				)
			),
			meridian_seed_block(
				'text-image',
				array(
					'heading'    => 'Lo que hemos aprendido en el sector salud',
					'body'       => '<p>La mayoría de los problemas de cumplimiento en una práctica en crecimiento no son fraude. Son una sede nueva que nunca recibió la actualización de políticas, un proveedor de facturación que nadie ha revisado y un usuario compartido en el equipo de recepción.</p><p>Empezamos donde está el riesgo: los sistemas que guardan datos de pacientes y los pasos entre una consulta y un cobro. Después redactamos controles que el personal clínico realmente va a seguir.</p>',
					'image_side' => 'right',
					'button'     => meridian_seed_link( 'Lea nuestras notas sobre salud', $url( 'insights' ) ),
				)
			),
			meridian_seed_block(
				'faq',
				array(
					'heading' => 'Preguntas de clientes del sector salud',
					'intro'   => '',
					'items'   => array(
						array( 'question' => '¿Trabajan con prácticas respaldadas por capital privado?', 'answer' => '<p>Sí. Alrededor de un tercio de nuestros clientes de salud tiene un propietario de capital privado. A menudo informamos tanto a la dirección de la práctica como al fondo, y conocemos bien las estructuras con organizaciones de servicios de gestión.</p>' ),
						array( 'question' => '¿Firman un acuerdo de socio comercial (BAA)?', 'answer' => '<p>Sí. Firmamos el acuerdo de socio comercial antes de ver cualquier información de salud protegida, y limitamos nuestro acceso a lo que el encargo necesita.</p>' ),
						array( 'question' => '¿Pueden ayudarnos a preparar una auditoría de una aseguradora?', 'answer' => '<p>Le ayudamos a organizar la documentación, probamos una muestra de reclamaciones como lo hará el auditor y corregimos las fallas de proceso antes de que empiece la auditoría. No prestamos representación legal; trabajamos con su abogado especializado en salud cuando participa uno.</p>' ),
					),
				)
			),
			$contact_band( 'Hable con alguien que conoce el sector salud', 'Indíquenos qué tipo de prestador es, cuántas sedes tiene y qué motivó su consulta.' ),
		),
	);

	$pages['industry-mfg'] = array(
		'title'   => 'Manufactura',
		'slug'    => 'manufactura',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'      => 'dark',
					'eyebrow'    => 'Manufactura',
					'heading'    => 'Impuestos y controles para fabricantes privados',
					'intro'      => 'Créditos por investigación, impuesto sobre las ventas en equipos, condiciones de los préstamos y normas para proveedores de defensa. Trabajamos en plantas del Medio Oeste desde 2009.',
					'primary'    => meridian_seed_link( 'Hable con nuestro equipo de manufactura', $url( 'contact' ) ),
					'background' => $img['factory-robotics'],
				)
			),
			meridian_seed_block(
				'card-grid',
				array(
					'heading' => 'Dónde más ayudamos a los fabricantes',
					'intro'   => 'Las mismas cuatro preguntas aparecen en casi todas las plantas que visitamos.',
					'cards'   => array(
						array( 'icon' => 'chart', 'title' => 'Créditos por investigación y desarrollo', 'text' => 'Los cambios de ingeniería, el herramental y las mejoras de proceso a menudo califican. Los documentamos para que el reclamo se sostenga.', 'link' => meridian_seed_link( 'Asesoría fiscal', $url( 'service-tax' ) ) ),
						array( 'icon' => 'building', 'title' => 'Exenciones del impuesto sobre las ventas', 'text' => 'La mayoría de los estados exime los equipos de fabricación y algunos servicios públicos. Muchas plantas siguen pagando impuesto por ambos.', 'link' => meridian_seed_link( 'Asesoría fiscal', $url( 'service-tax' ) ) ),
						array( 'icon' => 'scale', 'title' => 'Controles para bancos y propietarios', 'text' => 'Recuentos de inventario, contabilidad de costos y cierre mensual que resisten una revisión del banco o un proceso de venta.', 'link' => meridian_seed_link( 'Riesgo y cumplimiento', $url( 'service-risk' ) ) ),
						array( 'icon' => 'shield', 'title' => 'Preparación para CMMC', 'text' => 'Los proveedores de defensa necesitan un programa de seguridad documentado antes de renovar contratos. Le preparamos para la evaluación.', 'link' => meridian_seed_link( 'Riesgo y cumplimiento', $url( 'service-risk' ) ) ),
					),
				)
			),
			meridian_seed_block(
				'text-image',
				array(
					'heading'    => 'Lo que hemos aprendido en manufactura',
					'body'       => '<p>En una planta, los problemas fiscales y de control suelen empezar en el piso de producción. Un ingeniero mejora un proceso y nadie registra las horas, así que se pierde el crédito. Se compra una máquina pagando impuesto sobre las ventas porque compras nunca recibió el certificado de exención.</p><p>Los primeros días de cada encargo los pasamos con operaciones y compras, no solo con finanzas, y dejamos rutinas sencillas que guardan las pruebas mientras se hace el trabajo.</p>',
					'image'      => $img['factory-floor'],
					'image_side' => 'left',
					'button'     => meridian_seed_link( 'Lea nuestras notas sobre manufactura', $url( 'insights' ) ),
				)
			),
			meridian_seed_block(
				'faq',
				array(
					'heading' => 'Preguntas de fabricantes',
					'intro'   => '',
					'items'   => array(
						array( 'question' => '¿De verdad califican los cambios de ingeniería rutinarios para el crédito por investigación?', 'answer' => '<p>A menudo, sí. La prueba es si el trabajo intentó resolver una incertidumbre técnica mediante experimentación, no si produjo un producto nuevo. El herramental nuevo, los cambios de proceso y las series de prototipos son actividades que suelen calificar.</p>' ),
						array( 'question' => '¿Pueden trabajar sin interrumpir nuestra producción?', 'answer' => '<p>Sí. Programamos las entrevistas en planta y las observaciones de inventario según sus turnos y paradas, y la mayoría de las solicitudes de documentos van a finanzas, no a la línea.</p>' ),
						array( 'question' => '¿Trabajan con fabricantes que pertenecen a fondos de capital privado?', 'answer' => '<p>Sí. Apoyamos a empresas de cartera en la preparación de la calidad de los resultados, los controles antes de una venta y la estructura fiscal de adquisiciones complementarias, y podemos informar tanto al fondo como a la dirección.</p>' ),
					),
				)
			),
			$contact_band( 'Hable con alguien que conoce la manufactura', 'Indíquenos qué fabrica, dónde están sus plantas y qué motivó su consulta.' ),
		),
	);

	$pages['about'] = array(
		'title'   => 'Nosotros',
		'slug'    => 'nosotros',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'      => 'dark',
					'eyebrow'    => 'Sobre Meridian Advisory',
					'heading'    => 'Una firma independiente de Chicago desde 2009',
					'intro'      => 'Tres socios dejaron una firma nacional para dar a las empresas medianas una atención de alto nivel. Hoy somos 46 personas, y un socio sigue dirigiendo cada encargo.',
					'background' => $img['chicago-lakefront'],
				)
			),
			meridian_seed_block(
				'text-image',
				array(
					'heading'    => 'Por qué fundamos la firma',
					'body'       => '<p>Nuestros fundadores empezaron su carrera en las áreas fiscal y de riesgos de una firma contable nacional. Vieron el mismo patrón una y otra vez: los socios vendían el trabajo a los clientes medianos y luego los atendía quien estuviera disponible.</p><p>Meridian funciona al revés. Mantenemos equipos pequeños, aceptamos menos clientes de los que podríamos y no vendemos software ni cobramos comisiones por recomendación. Le damos el consejo que daríamos a nuestra propia empresa.</p>',
					'image'      => $img['team-meeting'],
					'image_side' => 'right',
				)
			),
			meridian_seed_block(
				'stats',
				array(
					'stats' => array(
						array( 'figure' => '46', 'label' => 'Personas en el equipo' ),
						array( 'figure' => '11', 'label' => 'Socios, cada uno al frente de sus propios encargos' ),
						array( 'figure' => '17', 'label' => 'Años de experiencia promedio de los socios' ),
						array( 'figure' => '96%', 'label' => 'De los clientes renuevan cada año' ),
					),
				)
			),
			meridian_seed_block(
				'card-grid',
				array(
					'heading' => 'Socios fundadores',
					'intro'   => 'Los tres siguen dirigiendo encargos de clientes.',
					'cards'   => array(
						array( 'icon' => 'people', 'title' => 'Laura Brennan, CPA', 'text' => 'Socia directora. Dirige el área fiscal y los clientes de manufactura. Veinticuatro años en impuestos federales y estatales.' ),
						array( 'icon' => 'people', 'title' => 'David Okafor, CPA, CISA', 'text' => 'Socio de riesgo y cumplimiento. Fue director de auditoría interna en un sistema hospitalario regional. Dirige los trabajos de SOC 2 y HIPAA.' ),
						array( 'icon' => 'people', 'title' => 'Miguel Santos, CPA', 'text' => 'Socio del sector salud. Asesora a grupos médicos y a sus propietarios en estructura, impuestos y cumplimiento. Atiende a clientes en español.' ),
					),
				)
			),
			meridian_seed_block(
				'testimonial',
				array(
					'quote'   => 'Nuestro análisis de riesgos HIPAA era una carpeta que nadie abría. Meridian lo convirtió en un plan de doce puntos y, para la siguiente auditoría de la aseguradora, habíamos cerrado once.',
					'name'    => 'Anil Mehra',
					'role'    => 'Director ejecutivo',
					'company' => 'Lakeshore Orthopedic Partners',
				)
			),
			$contact_band( 'Conozca al equipo', 'Visítenos en Lakeview Plaza o invítenos a su oficina. La primera conversación con un socio no tiene costo.' ),
		),
	);

	$pages['contact'] = array(
		'title'   => 'Contacto',
		'slug'    => 'contacto',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'   => 'light',
					'eyebrow' => 'Contacto',
					'heading' => 'Hable con un socio',
					'intro'   => 'Cuéntenos en qué está trabajando. Un socio lee cada consulta y responde en un día hábil, y la primera conversación no tiene costo.',
				)
			),
			$contact_band( 'Envíenos su consulta', 'Si tiene una fecha límite de presentación o de auditoría, inclúyala. Usamos sus datos solo para responder a esta consulta, como explica nuestra política de privacidad.' ),
			meridian_seed_block(
				'faq',
				array(
					'heading' => 'Qué ocurre después',
					'intro'   => '',
					'items'   => array(
						array( 'question' => '¿Quién lee mi mensaje?', 'answer' => '<p>Un socio del área que corresponde a su consulta. Si abarca impuestos y controles, la ven ambos socios.</p>' ),
						array( 'question' => '¿La primera conversación es realmente gratuita?', 'answer' => '<p>Sí. La primera hora es gratuita y no le obliga a nada. Si no somos la firma adecuada para el trabajo, se lo diremos y le sugeriremos quién podría serlo.</p>' ),
						array( 'question' => '¿Podemos reunirnos en persona?', 'answer' => '<p>Sí. Nuestra oficina está en 200 Lakeview Plaza, en Chicago, y visitamos a clientes en Illinois, Indiana y Wisconsin. Conozca más <a href="' . esc_url( $url( 'about' ) ) . '">sobre la firma</a>.</p>' ),
					),
				)
			),
		),
	);

	$pages['privacy'] = array(
		'title'   => 'Política de privacidad',
		'slug'    => 'politica-de-privacidad',
		'content' => array(
			meridian_seed_p( 'Esta política explica qué información recoge Meridian Advisory a través de este sitio web, cómo la usamos y qué opciones tiene usted.' ),
			meridian_seed_h2( 'Información que recogemos' ),
			meridian_seed_p( 'Cuando usa nuestro formulario de contacto, recogemos su nombre, su correo electrónico, su empresa si la indica y su mensaje. No solicitamos números de cuentas financieras, números de identificación fiscal ni información de salud a través de este sitio, y le pedimos que no los envíe.' ),
			meridian_seed_p( 'El sitio usa una sola cookie, que recuerda el idioma que usted eligió. No usamos cookies publicitarias.' ),
			meridian_seed_h2( 'Cómo la usamos' ),
			meridian_seed_ul(
				array(
					'Para responder a su consulta y organizar una primera conversación',
					'Para conservar un registro de la consulta durante un máximo de dos años',
					'Para cumplir nuestras obligaciones legales y profesionales como firma de CPA',
				)
			),
			meridian_seed_p( 'No vendemos información personal ni la compartimos con anunciantes.' ),
			meridian_seed_h2( 'Información de clientes' ),
			meridian_seed_p( 'La información que nos comparte como cliente se rige por su carta de encargo y por las normas profesionales aplicables a las firmas de CPA, no por esta política del sitio web.' ),
			meridian_seed_h2( 'Sus opciones' ),
			meridian_seed_p( 'Puede pedirnos que le mostremos, corrijamos o eliminemos la información que tenemos sobre usted. Escriba a hello@meridian-advisory.example o use la <a href="' . esc_url( $url( 'contact' ) ) . '">página de contacto</a>, y le responderemos en un plazo de treinta días.' ),
		),
	);

	$pages['insights'] = array(
		'title'   => 'Análisis',
		'slug'    => 'analisis',
		'excerpt' => 'Notas breves de nuestros socios sobre impuestos, controles y cumplimiento para empresas de salud y manufactura.',
		'content' => array(),
	);

	$pages['stress'] = array(
		'title'   => 'Prueba de diseño',
		'slug'    => 'prueba-de-diseno',
		'status'  => 'private',
		'content' => array(
			meridian_seed_block(
				'hero',
				array(
					'style'      => 'dark',
					'eyebrow'    => 'Página de prueba: títulos largos, muchas tarjetas y muchas preguntas',
					'heading'    => 'Impuestos en varios estados, documentación del crédito por investigación y pruebas de controles internos, para fabricantes privados medianos',
					'intro'      => 'Esta página privada contiene el contenido más largo de la demostración, para que las pruebas de diseño confirmen que nada se desborda en un teléfono.',
					'primary'    => meridian_seed_link( 'Solicite una propuesta para un análisis de nexo en varios estados', $url( 'contact' ) ),
					'secondary'  => meridian_seed_link( 'Vea todos nuestros servicios', $url( 'services' ) ),
					'background' => $img['factory-floor'],
				)
			),
			meridian_seed_block(
				'stats',
				array(
					'stats' => array(
						array( 'figure' => '1.100', 'label' => 'Declaraciones federales y estatales presentadas cada año para clientes en treinta y un estados' ),
						array( 'figure' => 'US$61', 'label' => 'Millones en créditos por investigación y desarrollo reclamados y documentados desde 2015' ),
						array( 'figure' => '96%', 'label' => 'De los clientes renuevan su encargo con nosotros cada año' ),
						array( 'figure' => '2009', 'label' => 'Año en que la firma abrió su oficina en Lakeview Plaza, Chicago' ),
					),
				)
			),
			meridian_seed_block(
				'card-grid',
				array(
					'heading' => 'Nueve áreas en las que los clientes suelen pedir ayuda durante su primer año con nosotros',
					'intro'   => 'Nueve tarjetas, algunas con foto, otras con icono y otras con títulos largos, para comprobar cómo se reorganiza la cuadrícula.',
					'cards'   => array(
						array( 'image' => $img['tax-review'], 'title' => 'Cumplimiento del impuesto sobre la renta federal y estatal para entidades transparentes', 'text' => 'Declaraciones de sociedades de personas y sociedades S, declaraciones compuestas y retenciones a socios en cada estado con nexo.', 'link' => meridian_seed_link( 'Asesoría fiscal', $url( 'service-tax' ) ) ),
						array( 'image' => $img['compliance-document'], 'title' => 'Preparación para SOC 2', 'text' => 'Análisis de brechas, diseño de controles y un examen simulado antes de que llegue la firma independiente.', 'link' => meridian_seed_link( 'Riesgo y cumplimiento', $url( 'service-risk' ) ) ),
						array( 'image' => $img['hospital-corridor'], 'title' => 'Análisis de riesgos de seguridad HIPAA', 'text' => 'Cada sistema con datos de pacientes, clasificado por riesgo, con un plan que su equipo de TI puede completar en un año.', 'link' => meridian_seed_link( 'Salud', $url( 'industry-health' ) ) ),
						array( 'icon' => 'chart', 'title' => 'Estudios del crédito por investigación y desarrollo con documentación contemporánea', 'text' => 'Entrevistas con ingenieros, registros de horas y archivos de proyecto reunidos como espera verlos un auditor del IRS.' ),
						array( 'icon' => 'building', 'title' => 'Impuesto sobre las ventas y el uso', 'text' => 'Certificados de exención, compras de equipos y exenciones de servicios públicos para plantas en varios estados.' ),
						array( 'icon' => 'scale', 'title' => 'Estructura societaria', 'text' => 'Reorganizaciones, adquisiciones y planes de sucesión para empresas familiares.' ),
						array( 'icon' => 'shield', 'title' => 'Preparación para la certificación CMMC (Cybersecurity Maturity Model Certification)', 'text' => 'Prácticas de seguridad documentadas para fabricantes que suministran al Departamento de Defensa.' ),
						array( 'icon' => 'document', 'title' => 'Auditoría interna', 'text' => 'De cuarenta a ochenta horas por trimestre, dedicadas a las áreas que más preocupan a la junta directiva.' ),
						array( 'icon' => 'people', 'title' => 'Planificación fiscal de propietarios y familias', 'text' => 'Remuneración, donaciones y planificación patrimonial para quienes son dueños de la empresa.' ),
					),
				)
			),
			meridian_seed_block(
				'steps',
				array(
					'heading' => 'Cinco etapas de un encargo combinado de impuestos y controles',
					'intro'   => 'Más pasos que los cuatro habituales, para comprobar cómo se reorganiza la fila.',
					'steps'   => array(
						array( 'title' => 'Primera conversación', 'text' => 'Una hora con un socio para acordar la pregunta y el plazo.' ),
						array( 'title' => 'Solicitud de documentos', 'text' => 'Una sola lista con declaraciones, estructura societaria, políticas y accesos a sistemas.' ),
						array( 'title' => 'Trabajo de campo', 'text' => 'Entrevistas, recorridos y pruebas con muestras durante tres a seis semanas.' ),
						array( 'title' => 'Hallazgos y recomendaciones', 'text' => 'Un informe escrito ordenado por valor y esfuerzo, comentado con la dirección antes de llegar a la junta directiva.' ),
						array( 'title' => 'Apoyo en la implementación', 'text' => 'Ayuda con las correcciones que su equipo decida hacer, durante el tiempo que la necesite.' ),
					),
				)
			),
			meridian_seed_block(
				'faq',
				array(
					'heading' => 'Doce preguntas, para probar una lista larga de respuestas',
					'intro'   => '',
					'items'   => array(
						array( 'question' => '¿Con qué tamaño de empresa trabajan?', 'answer' => '<p>Empresas privadas con ingresos de entre 20 y 500 millones de dólares.</p>' ),
						array( 'question' => '¿Son una firma de CPA con licencia?', 'answer' => '<p>Sí, con licencia en Illinois y socios con licencia en Illinois, Indiana y Wisconsin.</p>' ),
						array( 'question' => '¿Auditan estados financieros?', 'answer' => '<p>No. Asesoramos en impuestos y controles y trabajamos junto a su firma de auditoría.</p>' ),
						array( 'question' => '¿Cuánto dura un estudio del crédito por investigación y desarrollo en una empresa con varias plantas?', 'answer' => '<p>De seis a diez semanas, según el número de proyectos y la documentación que ya exista.</p>' ),
						array( 'question' => '¿Pueden representarnos en una auditoría del IRS?', 'answer' => '<p>Sí. Nuestros socios representan a clientes ante el IRS y las agencias tributarias estatales.</p>' ),
						array( 'question' => '¿Firman acuerdos de socio comercial?', 'answer' => '<p>Sí, antes de ver cualquier información de salud protegida.</p>' ),
						array( 'question' => '¿Pueden emitir nuestro informe SOC 2?', 'answer' => '<p>No. Nosotros le preparamos y una firma de CPA independiente emite el informe.</p>' ),
						array( 'question' => '¿Cómo fijan los honorarios?', 'answer' => '<p>Honorarios fijos por etapa, acordados antes de empezar cada una.</p>' ),
						array( 'question' => '¿Trabajan con propietarios de capital privado?', 'answer' => '<p>Sí, y podemos informar al fondo además de a la dirección.</p>' ),
						array( 'question' => '¿Pueden adaptarse a nuestro calendario de producción y a nuestro cierre mensual?', 'answer' => '<p>Sí. Programamos entrevistas y observaciones según los turnos, las paradas y el cierre.</p>' ),
						array( 'question' => '¿Dónde está su oficina?', 'answer' => '<p>200 Lakeview Plaza, Oficina 1400, Chicago. También visitamos a clientes en todo el Medio Oeste.</p>' ),
						array( 'question' => '¿Cómo empezamos?', 'answer' => '<p>Use la <a href="' . esc_url( $url( 'contact' ) ) . '">página de contacto</a> y un socio le responderá en un día hábil.</p>' ),
					),
				)
			),
			$contact_band( 'Una banda de contacto al final de una página larga', 'El formulario, los datos de la firma y esta introducción deben caber en el ancho de un teléfono.' ),
		),
	);

	$posts = array(
		'insight-section-174' => array(
			'title'   => 'La Sección 174 al cierre del año: los gastos de investigación en su declaración de 2026',
			'slug'    => 'seccion-174-gastos-de-investigacion-declaracion-2026',
			'date'    => '2026-11-12 09:00:00',
			'excerpt' => 'Los gastos de investigación nacionales vuelven a deducirse en el año en que se pagan. Qué significa para su declaración de 2026 y su planificación de cierre de año.',
			'content' => array(
				meridian_seed_p( 'Para los ejercicios fiscales que empezaron después del 31 de diciembre de 2024, los gastos de investigación y experimentación nacionales vuelven a deducirse en el año en que se pagan o se incurren. La ley de 2025 que restableció la deducción ya no es una novedad, pero muchas empresas medianas verán su efecto completo solo al cerrar sus libros de 2026. La investigación realizada fuera de Estados Unidos se sigue amortizando en quince años.' ),
				meridian_seed_h2( 'El saldo de 2022 a 2024' ),
				meridian_seed_p( 'Entre 2022 y 2024, los gastos de investigación nacionales debían capitalizarse y repartirse en cinco años. La parte de esos gastos que aún no se había amortizado no se perdió. Por lo general, las empresas podían deducir el saldo pendiente en su declaración de 2025 o repartirlo entre sus declaraciones de 2025 y 2026. Si su empresa eligió repartirlo, parte de esa deducción corresponde a su declaración de 2026 y ya debería figurar en su proyección y en sus pagos estimados.' ),
				meridian_seed_h2( 'Antes del cierre de 2026' ),
				meridian_seed_ul(
					array(
						'Confirme cómo trató su declaración de 2025 el saldo pendiente de 2022 a 2024 y qué queda para 2026',
						'Incluya la deducción por investigación en sus pagos estimados del cuarto trimestre',
						'Revise cómo se combinan la deducción y su crédito por investigación, porque una afecta al otro',
						'Mantenga al día los registros de proyectos y de horas, para que el estudio del crédito del próximo año no dependa de la memoria',
					)
				),
				meridian_seed_p( 'Esta nota es información general, no asesoramiento para su situación. Consulte a su asesor fiscal antes de actuar.' ),
			),
		),
		'insight-hipaa' => array(
			'title'   => 'Cinco hallazgos que vemos en casi todos los análisis de riesgos HIPAA',
			'slug'    => 'cinco-hallazgos-analisis-de-riesgos-hipaa',
			'date'    => '2026-10-20 09:00:00',
			'excerpt' => 'Tras más de sesenta análisis de riesgos para grupos médicos y centros de cirugía, las mismas cinco carencias se repiten. La mayoría cuesta poco corregirlas.',
			'content' => array(
				meridian_seed_p( 'Hemos completado más de sesenta análisis de riesgos de seguridad HIPAA para grupos médicos, centros de cirugía y prestadores de salud conductual. Los mismos cinco hallazgos aparecen en casi todos.' ),
				meridian_seed_h2( 'Los cinco hallazgos' ),
				meridian_seed_ul(
					array(
						'Un inventario de activos que omite computadoras portátiles, tabletas y servicios en la nube incorporados en los dos últimos años',
						'Usuarios compartidos en la recepción o en el área clínica',
						'Registros de auditoría activados que nadie revisa',
						'Proveedores con acceso a datos de pacientes sin un acuerdo de socio comercial firmado',
						'Copias de seguridad que se ejecutan cada noche pero nunca se han restaurado en una prueba',
					)
				),
				meridian_seed_h2( 'Por qué importan' ),
				meridian_seed_p( 'Ninguno es grave por sí solo. Juntos, son lo que convierte una computadora portátil perdida o un correo de suplantación en una brecha que hay que notificar. Cada uno suele poder cerrarse en un trimestre, con herramientas que la práctica ya paga.' ),
			),
		),
		'insight-lender-controls' => array(
			'title'   => 'Qué buscan los bancos en los controles internos de un fabricante',
			'slug'    => 'que-buscan-los-bancos-en-los-controles',
			'date'    => '2026-09-08 09:00:00',
			'excerpt' => 'Antes de una refinanciación, el banco revisa mucho más que sus indicadores financieros. Estos son los controles por los que preguntan primero sus examinadores.',
			'content' => array(
				meridian_seed_p( 'Cuando un fabricante refinancia su deuda, el banco envía a un examinador de campo antes de que se reúna el comité de crédito. El examinador no audita los estados financieros. Quiere saber si se puede confiar en las cifras de su base de préstamo.' ),
				meridian_seed_h2( 'Dónde miran primero los examinadores' ),
				meridian_seed_ul(
					array(
						'Recuentos de inventario: con qué frecuencia, quién cuenta y cómo se resuelven las diferencias',
						'Cuentas por cobrar: exactitud de la antigüedad, notas de crédito y concentración de clientes',
						'Corte: si los envíos y las facturas caen en el mismo mes',
						'Separación de funciones en compras y pagos',
						'Cierre mensual: cuánto tarda y quién lo revisa',
					)
				),
				meridian_seed_p( 'Una revisión breve de controles tres meses antes del examen suele costar menos que los informes adicionales que exigirá el banco si el examinador encuentra fallas.' ),
			),
		),
	);

	return array(
		'pages' => $pages,
		'posts' => $posts,
		'seo'   => meridian_seo_es(),
	);
}

/**
 * Rank Math focus keyword, meta description and, where the page title lacks the keyword, SEO
 * title per seed key (Spanish). The seed stores them as post meta.
 *
 * @return array<string,array<string,string>>
 */
function meridian_seo_es(): array {
	return array(
		'home' => array( 'keyword' => 'asesoría fiscal y de cumplimiento', 'description' => 'Asesoría fiscal y de cumplimiento para empresas privadas de salud y manufactura, de una firma de Chicago donde un socio dirige cada encargo.', 'title' => 'Asesoría fiscal y de cumplimiento en Chicago %sep% %sitename%' ),
		'services' => array( 'keyword' => 'servicios', 'description' => 'Nuestros servicios: asesoría fiscal y riesgo y cumplimiento, dos especialidades que trabajan juntas, con honorarios fijos por etapa.', 'title' => 'Servicios: asesoría fiscal, riesgo y cumplimiento %sep% %sitename%' ),
		'service-tax' => array( 'keyword' => 'asesoría fiscal', 'description' => 'Asesoría fiscal para empresas privadas y sus propietarios: declaraciones federales y estatales, créditos por investigación, impuesto sobre las ventas y auditorías del IRS.' ),
		'service-risk' => array( 'keyword' => 'riesgo y cumplimiento', 'description' => 'Riesgo y cumplimiento para empresas medianas: diseño y prueba de controles, preparación para SOC 2, análisis de riesgos HIPAA y auditoría interna.' ),
		'industries' => array( 'keyword' => 'sectores', 'description' => 'Dos sectores que conocemos a fondo: los prestadores de salud y los fabricantes son ocho de cada diez de nuestros clientes.', 'title' => 'Sectores: salud y manufactura %sep% %sitename%' ),
		'industry-health' => array( 'keyword' => 'salud', 'description' => 'Impuestos y cumplimiento en salud: grupos médicos, centros de cirugía ambulatoria, salud conductual, atención domiciliaria y empresas de facturación.', 'title' => 'Impuestos y cumplimiento en salud %sep% %sitename%' ),
		'industry-mfg' => array( 'keyword' => 'manufactura', 'description' => 'Impuestos y controles en manufactura: créditos por investigación, impuesto sobre las ventas en equipos, condiciones de los préstamos y normas de defensa.', 'title' => 'Impuestos y controles en manufactura %sep% %sitename%' ),
		'about' => array( 'keyword' => 'firma independiente', 'description' => 'Meridian Advisory es una firma independiente de Chicago fundada en 2009. Hoy somos 46 personas, y un socio sigue dirigiendo cada encargo.', 'title' => 'Una firma independiente de Chicago desde 2009 %sep% %sitename%' ),
		'contact' => array( 'keyword' => 'hable con un socio', 'description' => 'Hable con un socio sobre su consulta fiscal o de cumplimiento. Respondemos en un día hábil, y la primera conversación no tiene costo.', 'title' => 'Hable con un socio %sep% %sitename%' ),
		'privacy' => array( 'keyword' => 'política de privacidad', 'description' => 'Nuestra política de privacidad: qué información recoge este sitio a través del formulario de contacto, cómo la usamos y qué opciones tiene usted.' ),
		'insights' => array( 'keyword' => 'análisis', 'description' => 'Notas breves de nuestros socios sobre impuestos, controles y cumplimiento para empresas de salud y manufactura.' ),
		'insight-section-174' => array( 'keyword' => 'gastos de investigación', 'description' => 'La Sección 174 al cierre del año: los gastos de investigación nacionales vuelven a deducirse en el año en que se pagan. Qué significa para su declaración de 2026.' ),
		'insight-hipaa' => array( 'keyword' => 'HIPAA', 'description' => 'Cinco hallazgos que vemos en casi todos los análisis de riesgos HIPAA de grupos médicos y centros de cirugía. La mayoría cuesta poco corregirlos.' ),
		'insight-lender-controls' => array( 'keyword' => 'banco', 'description' => 'Qué buscan los bancos en los controles internos de un fabricante antes de una refinanciación: inventarios, cuentas por cobrar, cortes y separación de funciones.' ),
	);
}
