<?php
//---------------------------------------------------------------------------
//Vista de Catalogo de articulos...
//---------------------------------------------------------------------------
// Datos que recibe:
//    $registros --> array con los registros de la tabla de articulos.
//    $total --> número de registros totales de la tabla de articulos.
//    $pagina --> numero de pagina que se esta obteniendo.
//    $lineas --> numero de lineas visibles por pagina.
//---------------------------------------------------------------------------
/*-----
depurar( array( 
  'id_controlador' => aplicacion::$id_controlador,
  'id_accion' => aplicacion::$id_accion,
  'pagina' => $pagina,
  'lineas' => $lineas,
  'total' => $total,
  'registros' => $registros,
));
//-----*/

//pagina::incluir_css( 'archivo.css');
//echo $local;
?>
<h1>Catálogo de Articulos</h1>
<div class="hoja">
<?php //Generar los registros obtenidos de articulos.
if (is_array($registros)) {
  $modelo= new articulo;
  foreach($registros as $indice => $registro) {
    $modelo->llenar( $registro);
    
    //Opcion 1: Siguiendo el framework
    vista::generarPieza( 'ficha_articulo', array( 'articulo'=>$modelo, 'pagina'=>$pagina));
    
    //Opcion 2: incluir a mano.
    //include( 'ficha_articulo.php');
	//$articulo= $modelo;
    //include( 'vistas/piezas/ficha_articulo.php');
    
    //Opcion 3: aqui a mano.
    //echo '<div>'; print_r( $modelo); echo '</div>'; 
	/*---*xxx/
	$articulo= $modelo;
if (!isset($pagina) || empty($pagina)) $pagina= 1;
if (!isset($cesta)) $cesta= true;
$fmtPrecio= number_format( $articulo->precio, 2, ',', '.');
if ($articulo->precio < 20.00) {
  $fmtPrecio= '<span class="precio-bajo">'.$fmtPrecio.'<span>';
}
?>
<div class="articulo">
  <div class="caja-sombra">
    <?php echo $articulo->referencia;?><br/>
    <?php echo htmlentities( $articulo->texto);?><br/>
  <div class="der">Precio: <?php echo $fmtPrecio;?>€</div>
    <?php if ($cesta) {
      $url= '?'.http_build_query( array('a'=>'catalogo.add', 'ref'=>$articulo->referencia, 'p'=>$pagina));
    echo '<a href="'.$url.'">';
    echo '<img src="recursos/cesta.png" title="Agregar a la cesta" alt="Agregar a la cesta" width="32px" height="auto"/>';
    echo '</a>';
  }// ?>
  </div>
</div>
<?php
	//---*/
    
  }//foreach
} else {
  echo 'No hay datos.';
  /*----*xx/
  //Probar el sistema de errores de la clase "modelo".
  $modelo= new articulo;
  depurar( 'Modelo 1= '.var_export( $modelo->listaErrores(), true));
  depurar( 'Hay errores 1= '.var_export( $modelo->hayErrores(), true)); 
  $modelo->ponerError( null, 'Error generico de la clase.');
  depurar( 'Hay errores 2= '.var_export( $modelo->hayErrores(), true));
  $modelo->ponerError( 'precio', 'El precio no puede ser negativo.');
  depurar( 'Hay error [null]= '.var_export( $modelo->hayErrorEn( null), true));
  depurar( 'Hay error [precio]= '.var_export( $modelo->hayErrorEn( 'precio'), true));
  depurar( 'Hay error [otro]= '.var_export( $modelo->hayErrorEn( 'otro'), true));
  //-----*/
  
}//if
?>
</div>

<div class="salto"></div>

<?php //Generar el pie de la tabla con la informacion y paginador
vista::generarPieza( 'paginador', array( 'url'=>array('a'=>'catalogo'), 'total'=>$total, 'pagina'=>$pagina, 'lineas'=>$lineas));
?>

<div class="salto"></div>
<?php //Informar del contenido de la cesta.
  /*---*X/
  $cesta= sesion::get( 'cesta', null);
  if (!($cesta instanceof Cesta)) {
    $cesta= new Cesta();
  }//if
  //---*/
  $cesta= Cesta::instancia_de_sesion();
  
  echo '<pre>';
  echo sprintf( 
      'Hay %s artículos en la cesta con un total de %d unidades.'
    , $cesta->total_articulos()
    , $cesta->total_unidades()
  );
  echo '</pre>';
?>