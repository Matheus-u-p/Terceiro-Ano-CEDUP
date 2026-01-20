unit UModulo;

interface

uses
  System.SysUtils, System.Classes, Data.DB, DBAccess, Uni, MemDS, UniProvider,
  MySQLUniProvider;

type
  TModulo = class(TDataModule)
    conexao: TUniConnection;
    provider: TMySQLUniProvider;
    transaction: TUniTransaction;
    SQLOff: TUniSQL;
    Processos: TUniStoredProc;
    uqUsuarios: TUniQuery;
    udsUsuarios: TUniDataSource;
    uqContatos: TUniQuery;
    udsContatos: TUniDataSource;
  private
    { Private declarations }
  public
    { Public declarations }
  end;

var
  Modulo: TModulo;

implementation

{%CLASSGROUP 'FMX.Controls.TControl'}

{$R *.dfm}

end.
