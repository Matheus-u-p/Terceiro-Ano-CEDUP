object Modulo: TModulo
  Height = 588
  Width = 644
  object conexao: TUniConnection
    ProviderName = 'MySQL'
    Port = 3306
    Database = 'bdsyssales353'
    Username = 'root'
    Server = 'localhost'
    Connected = True
    Left = 92
    Top = 72
  end
  object provider: TMySQLUniProvider
    Left = 153
    Top = 72
  end
  object transaction: TUniTransaction
    DefaultConnection = conexao
    Left = 219
    Top = 72
  end
  object SQLOff: TUniSQL
    Connection = conexao
    Left = 283
    Top = 72
  end
  object Processos: TUniStoredProc
    Connection = conexao
    Left = 344
    Top = 72
  end
  object uqCategoria: TUniQuery
    Connection = conexao
    SQL.Strings = (
      'select * from categoria')
    Active = True
    Left = 120
    Top = 184
  end
  object udsCategoria: TUniDataSource
    Left = 120
    Top = 256
  end
  object uqCliente: TUniQuery
    Connection = conexao
    SQL.Strings = (
      'select * from cliente')
    Left = 200
    Top = 184
  end
  object udsCliente: TUniDataSource
    Left = 200
    Top = 256
  end
  object uqDependente: TUniQuery
    Connection = conexao
    SQL.Strings = (
      'select * from dependente')
    Active = True
    Left = 272
    Top = 184
  end
  object udaDependente: TUniDataSource
    Left = 272
    Top = 256
  end
  object uqFone_Cliente: TUniQuery
    Connection = conexao
    SQL.Strings = (
      'select * from fone_cliente')
    Active = True
    Left = 360
    Top = 184
  end
  object udsFone_Cliente: TUniDataSource
    Left = 360
    Top = 256
  end
  object uqFormaPag: TUniQuery
    Connection = conexao
    SQL.Strings = (
      'select * from formapag')
    Active = True
    Left = 464
    Top = 192
  end
  object udsFormaPag: TUniDataSource
    Left = 464
    Top = 264
  end
  object uqFuncionario: TUniQuery
    Connection = conexao
    SQL.Strings = (
      'select * from funcionario')
    Active = True
    Left = 96
    Top = 344
  end
  object udsFuncionario: TUniDataSource
    Left = 88
    Top = 416
  end
  object uqItens: TUniQuery
    Connection = conexao
    SQL.Strings = (
      'select * from itens')
    Active = True
    Left = 184
    Top = 352
  end
  object udsItens: TUniDataSource
    Left = 184
    Top = 424
  end
  object uqProduto: TUniQuery
    Connection = conexao
    SQL.Strings = (
      'select * from produto')
    Active = True
    Left = 280
    Top = 360
  end
  object udsProduto: TUniDataSource
    Left = 280
    Top = 432
  end
  object uqUsuarios: TUniQuery
    Connection = conexao
    SQL.Strings = (
      'select * from usuarios')
    Active = True
    Left = 376
    Top = 376
  end
  object udsUsuarios: TUniDataSource
    Left = 376
    Top = 448
  end
  object uqVenda: TUniQuery
    Connection = conexao
    SQL.Strings = (
      'select * from venda')
    Active = True
    Left = 456
    Top = 360
  end
  object udsVenda: TUniDataSource
    Left = 456
    Top = 432
  end
  object uqFornecedores: TUniQuery
    Connection = conexao
    SQL.Strings = (
      'select * from fornecedores;')
    Active = True
    Left = 40
    Top = 184
  end
  object udsFornecedores: TUniDataSource
    DataSet = uqFornecedores
    Left = 32
    Top = 256
  end
end
