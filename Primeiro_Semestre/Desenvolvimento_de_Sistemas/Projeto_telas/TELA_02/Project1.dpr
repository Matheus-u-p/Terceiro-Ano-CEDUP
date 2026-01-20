program Project1;

uses
  System.StartUpCopy,
  FMX.Forms,
  Unit1 in 'Unit1.pas' {FormConsultaCliente};

{$R *.res}

begin
  Application.Initialize;
  Application.CreateForm(TFormConsultaCliente, FormConsultaCliente);
  Application.Run;
end.