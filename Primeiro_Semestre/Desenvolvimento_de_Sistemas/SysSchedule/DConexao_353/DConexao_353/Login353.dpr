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
  UContato in 'UContato.pas' {fContato};

{$R *.res}

begin
  Application.Initialize;
// Colocar o módulo antes de todos
Application.CreateForm(TModulo, Modulo);
//colocar o a tela splash aqui
  Application.CreateForm(TFSplash, FSplash);
  // Tela de Login
Application.CreateForm(TFLogin, FLogin);

Application.Run;
end.
