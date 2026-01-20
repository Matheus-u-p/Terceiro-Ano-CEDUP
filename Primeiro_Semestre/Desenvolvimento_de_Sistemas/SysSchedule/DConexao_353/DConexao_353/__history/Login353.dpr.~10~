program Login353;

uses
  System.StartUpCopy,
  FMX.Forms,
  UPrincipal in 'UPrincipal.pas' {FPrincipal},
  UModulo in 'UModulo.pas' {Modulo: TDataModule},
  ULogin in 'ULogin.pas' {FLogin},
  USplash in 'USplash.pas' {FSplash},
  UCadastro in 'UCadastro.pas' {fcadastro},
  Uusuarios in 'Uusuarios.pas' {fusuario},
  Uprodutos in 'Uprodutos.pas' {fprodutos},
  Uclientes in 'Uclientes.pas' {fclientes},
  Ufornecedores in 'Ufornecedores.pas' {ffornecedores},
  Uvendas in 'Uvendas.pas' {fvendas},
  Ucompras in 'Ucompras.pas' {fcompras},
  Urelatorios in 'Urelatorios.pas' {frelatorios};

{$R *.res}

begin
  Application.Initialize;
// Colocar o módulo antes de todos
Application.CreateForm(TModulo, Modulo);
  Application.CreateForm(TFSplash, FSplash);
  // Tela de Login
Application.CreateForm(TFLogin, FLogin);
{ TIRAR TODOS OS DEMAIS DAQUI E IR COLOCANDO NOS BOTÕES DE CHAMADA }
// Tirar o formulário principal daqui
//Application.CreateForm(TFPrincipal, FPrincipal);
// Os demais ir comentando
Application.Run;
end.
