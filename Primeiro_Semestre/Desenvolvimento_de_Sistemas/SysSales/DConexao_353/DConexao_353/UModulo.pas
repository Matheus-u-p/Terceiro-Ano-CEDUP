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
    uqCategoria: TUniQuery;
    udsCategoria: TUniDataSource;
    uqCliente: TUniQuery;
    udsCliente: TUniDataSource;
    uqDependente: TUniQuery;
    udaDependente: TUniDataSource;
    uqFone_Cliente: TUniQuery;
    udsFone_Cliente: TUniDataSource;
    uqFormaPag: TUniQuery;
    udsFormaPag: TUniDataSource;
    uqFuncionario: TUniQuery;
    udsFuncionario: TUniDataSource;
    uqItens: TUniQuery;
    udsItens: TUniDataSource;
    uqProduto: TUniQuery;
    udsProduto: TUniDataSource;
    uqUsuarios: TUniQuery;
    udsUsuarios: TUniDataSource;
    uqVenda: TUniQuery;
    udsVenda: TUniDataSource;
    uqFornecedores: TUniQuery;
    udsFornecedores: TUniDataSource;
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
