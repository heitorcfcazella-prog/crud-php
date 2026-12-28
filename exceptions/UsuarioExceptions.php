<?php

class UsuarioException extends Exception {}
class DadosUsuarioInvalidosException extends UsuarioException {}
class AutenticacaoException extends UsuarioException {}
class UsuarioNaoEncontradoException extends UsuarioException {}
?>