<?php
/*class mi_controller extends controlador
{

}*/
class controlador_prueba extends controlador
{
	
	public function accion_inicio1()	
	{
		echo 'Hola Mundo! $this->accion_defecto';
		echo "Hola Mundo! $this->accion_defecto}";
	}
	
	public function accion_inicio()	
	{
		//vista::$plantilla= 'privada.php';
		
		//vista::generarPagina();
		/*vista::generarPagina( null, 
			array( 'contenido' => 'Hola Mundo!')
		);*/
		vista::generarPagina( 'inicio');
		
		//echo $this->plantilla;
		//echo vista::$plantilla;
		
		//header('Content-Type: application/json');
		//echo '{"var1":"hola","var2":635436}';
		
		//$datos= array( 'var1' => 'hola', 'var2' => 635436);
		//echo json_encode( $datos);
		
	}
	
	
}
